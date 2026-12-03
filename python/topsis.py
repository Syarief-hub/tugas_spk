#!/usr/bin/env python3
"""
Mesin perhitungan TOPSIS (Technique for Order Preference by Similarity
to Ideal Solution) — murni Python standard library, tanpa numpy/pandas.

Dipanggil oleh Laravel (app/Services/TopsisService.php) sebagai proses
terpisah: Laravel mengirim JSON lewat stdin, script ini menulis hasil
JSON ke stdout.

Format input (JSON):
{
  "criteria": [
    {"code": "C1", "weight": 25, "attribute": "benefit"},
    {"code": "C5", "weight": 10, "attribute": "cost"}
  ],
  "alternatives": [
    {"code": "A1", "name": "Login & SSO"},
    {"code": "A2", "name": "KRS Online"}
  ],
  "scores": {
    "A1": {"C1": 5, "C5": 15},
    "A2": {"C1": 4, "C5": 25}
  }
}

Bobot boleh dalam persen (total 100) atau fraksi (total 1); bobot selalu
dinormalisasi proporsional terhadap totalnya di dalam perhitungan.

Format output (JSON) bila sukses:
{
  "ok": true,
  "weights_normalized": {"C1": 0.25, ...},
  "divisors": {"C1": 9.539392, ...},
  "decision_matrix": {"A1": {"C1": 5, ...}, ...},
  "normalized_matrix": {"A1": {"C1": 0.5241, ...}, ...},   # R
  "weighted_matrix": {"A1": {"C1": 0.1310, ...}, ...},     # Y
  "ideal_positive": {"C1": 0.1310, ...},                   # A+
  "ideal_negative": {"C1": 0.0786, ...},                   # A-
  "distances": {"A1": {"d_plus": 0.0127, "d_minus": 0.0943}, ...},
  "preferences": {"A1": 0.8815, ...},                      # V
  "ranking": [{"rank": 1, "code": "A1", "name": "...", "value": 0.8815}, ...]
}

Bila gagal: {"ok": false, "error": "pesan kesalahan yang jelas"}
ditulis ke stdout dan proses keluar dengan kode 1.
"""

import json
import math
import sys


class TopsisError(ValueError):
    """Kesalahan validasi/perhitungan yang pesannya aman ditampilkan."""


def _is_number(value):
    return isinstance(value, (int, float)) and not isinstance(value, bool) \
        and math.isfinite(value)


def _validate(data):
    if not isinstance(data, dict):
        raise TopsisError("Input harus berupa objek JSON.")

    criteria = data.get("criteria")
    alternatives = data.get("alternatives")
    scores = data.get("scores")

    if not isinstance(criteria, list) or not criteria:
        raise TopsisError("Daftar kriteria kosong atau tidak valid.")
    if not isinstance(alternatives, list) or not alternatives:
        raise TopsisError("Daftar alternatif kosong atau tidak valid.")
    if not isinstance(scores, dict) or not scores:
        raise TopsisError("Nilai penilaian (scores) kosong atau tidak valid.")

    crit_codes = []
    for i, c in enumerate(criteria):
        if not isinstance(c, dict) or not c.get("code"):
            raise TopsisError(f"Kriteria ke-{i + 1} tidak memiliki kode.")
        code = str(c["code"])
        if code in crit_codes:
            raise TopsisError(f"Kode kriteria duplikat: {code}.")
        crit_codes.append(code)
        if not _is_number(c.get("weight")):
            raise TopsisError(f"Bobot kriteria {code} harus berupa angka.")
        if c["weight"] <= 0:
            raise TopsisError(f"Bobot kriteria {code} harus lebih besar dari 0.")
        attr = str(c.get("attribute", "")).lower()
        if attr not in ("benefit", "cost"):
            raise TopsisError(
                f"Atribut kriteria {code} harus 'benefit' atau 'cost', "
                f"bukan '{c.get('attribute')}'."
            )
        c["attribute"] = attr

    alt_codes = []
    for i, a in enumerate(alternatives):
        if not isinstance(a, dict) or not a.get("code"):
            raise TopsisError(f"Alternatif ke-{i + 1} tidak memiliki kode.")
        code = str(a["code"])
        if code in alt_codes:
            raise TopsisError(f"Kode alternatif duplikat: {code}.")
        alt_codes.append(code)

    for alt in alt_codes:
        row = scores.get(alt)
        if not isinstance(row, dict):
            raise TopsisError(f"Nilai untuk alternatif {alt} belum diisi.")
        for crit in crit_codes:
            if crit not in row or row[crit] is None or row[crit] == "":
                raise TopsisError(
                    f"Nilai alternatif {alt} untuk kriteria {crit} masih kosong."
                )
            if not _is_number(row[crit]):
                raise TopsisError(
                    f"Nilai alternatif {alt} untuk kriteria {crit} harus berupa angka."
                )
            if row[crit] < 0:
                raise TopsisError(
                    f"Nilai alternatif {alt} untuk kriteria {crit} tidak boleh negatif."
                )

    return criteria, alternatives, scores


def compute(data):
    """Hitung TOPSIS dari data input (dict) dan kembalikan dict hasil."""
    criteria, alternatives, scores = _validate(data)

    crit_codes = [str(c["code"]) for c in criteria]
    alt_codes = [str(a["code"]) for a in alternatives]
    alt_names = {str(a["code"]): str(a.get("name") or a["code"]) for a in alternatives}

    total_weight = sum(float(c["weight"]) for c in criteria)
    weights = {str(c["code"]): float(c["weight"]) / total_weight for c in criteria}
    attributes = {str(c["code"]): c["attribute"] for c in criteria}

    decision = {
        alt: {crit: float(scores[alt][crit]) for crit in crit_codes}
        for alt in alt_codes
    }

    # 1. Pembagi normalisasi: sqrt(sum(x_ij^2)) per kriteria.
    divisors = {}
    for crit in crit_codes:
        divisor = math.sqrt(sum(decision[alt][crit] ** 2 for alt in alt_codes))
        if divisor == 0:
            raise TopsisError(
                f"Semua nilai untuk kriteria {crit} bernilai 0, "
                "normalisasi tidak dapat dilakukan."
            )
        divisors[crit] = divisor

    # 2. Matriks ternormalisasi R dan matriks terbobot Y.
    normalized = {
        alt: {crit: decision[alt][crit] / divisors[crit] for crit in crit_codes}
        for alt in alt_codes
    }
    weighted = {
        alt: {crit: normalized[alt][crit] * weights[crit] for crit in crit_codes}
        for alt in alt_codes
    }

    # 3. Solusi ideal positif (A+) dan negatif (A-).
    ideal_positive = {}
    ideal_negative = {}
    for crit in crit_codes:
        column = [weighted[alt][crit] for alt in alt_codes]
        if attributes[crit] == "benefit":
            ideal_positive[crit] = max(column)
            ideal_negative[crit] = min(column)
        else:  # cost: semakin kecil semakin baik
            ideal_positive[crit] = min(column)
            ideal_negative[crit] = max(column)

    # 4. Jarak ke solusi ideal dan nilai preferensi V.
    distances = {}
    preferences = {}
    for alt in alt_codes:
        d_plus = math.sqrt(
            sum((weighted[alt][crit] - ideal_positive[crit]) ** 2 for crit in crit_codes)
        )
        d_minus = math.sqrt(
            sum((weighted[alt][crit] - ideal_negative[crit]) ** 2 for crit in crit_codes)
        )
        distances[alt] = {"d_plus": d_plus, "d_minus": d_minus}
        total = d_plus + d_minus
        preferences[alt] = (d_minus / total) if total > 0 else 0.5

    ordered = sorted(alt_codes, key=lambda a: preferences[a], reverse=True)
    ranking = [
        {
            "rank": i + 1,
            "code": alt,
            "name": alt_names[alt],
            "value": preferences[alt],
        }
        for i, alt in enumerate(ordered)
    ]

    return {
        "ok": True,
        "weights_normalized": weights,
        "divisors": divisors,
        "decision_matrix": decision,
        "normalized_matrix": normalized,
        "weighted_matrix": weighted,
        "ideal_positive": ideal_positive,
        "ideal_negative": ideal_negative,
        "distances": distances,
        "preferences": preferences,
        "ranking": ranking,
    }


def main(argv):
    try:
        if len(argv) > 1:
            with open(argv[1], "r", encoding="utf-8") as fh:
                raw = fh.read()
        else:
            raw = sys.stdin.read()
        if not raw.strip():
            raise TopsisError("Tidak ada data JSON yang diterima.")
        data = json.loads(raw)
    except TopsisError as exc:
        print(json.dumps({"ok": False, "error": str(exc)}, ensure_ascii=False))
        return 1
    except (OSError, json.JSONDecodeError) as exc:
        print(json.dumps(
            {"ok": False, "error": f"Input JSON tidak valid: {exc}"},
            ensure_ascii=False,
        ))
        return 1

    try:
        result = compute(data)
    except TopsisError as exc:
        print(json.dumps({"ok": False, "error": str(exc)}, ensure_ascii=False))
        return 1

    print(json.dumps(result, ensure_ascii=False))
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv))
