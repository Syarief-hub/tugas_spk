#!/usr/bin/env python3
"""
Uji mesin TOPSIS dengan data uji resmi Tugas Besar SPK SIAT.

Jalankan:  python3 python/test_topsis.py
Hasil yang diharapkan (toleransi 0.001):
  V: A1=0.8815, A2=0.5692, A3=0.5641, A4=0.4872, A5=0.2481
  Ranking: A1 > A2 > A3 > A4 > A5
  A+ = [0.1310, 0.0970, 0.1155, 0.0725, 0.0211, 0.0176] (urutan C1..C6)
"""

import subprocess
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))

from topsis import compute  # noqa: E402

TOL = 0.001

DATA = {
    "criteria": [
        {"code": "C1", "weight": 25, "attribute": "benefit"},  # Urgensi
        {"code": "C2", "weight": 20, "attribute": "benefit"},  # Pengguna Terdampak
        {"code": "C3", "weight": 20, "attribute": "benefit"},  # Frekuensi
        {"code": "C4", "weight": 15, "attribute": "benefit"},  # Dampak Akademik
        {"code": "C5", "weight": 10, "attribute": "cost"},     # Biaya
        {"code": "C6", "weight": 10, "attribute": "cost"},     # Waktu
    ],
    "alternatives": [
        {"code": "A1", "name": "Login & SSO"},
        {"code": "A2", "name": "KRS Online"},
        {"code": "A3", "name": "Nilai & KHS"},
        {"code": "A4", "name": "Jadwal Kuliah"},
        {"code": "A5", "name": "Pembayaran & Validasi UKT"},
    ],
    "scores": {
        "A1": {"C1": 5, "C2": 5000, "C3": 5, "C4": 5, "C5": 15, "C6": 7},
        "A2": {"C1": 5, "C2": 4800, "C3": 4, "C4": 5, "C5": 25, "C6": 14},
        "A3": {"C1": 4, "C2": 4500, "C3": 4, "C4": 5, "C5": 20, "C6": 10},
        "A4": {"C1": 3, "C2": 4000, "C3": 3, "C4": 4, "C5": 10, "C6": 5},
        "A5": {"C1": 4, "C2": 4700, "C3": 3, "C4": 4, "C5": 30, "C6": 21},
    },
}

EXPECTED_V = {"A1": 0.8815, "A2": 0.5692, "A3": 0.5641, "A4": 0.4872, "A5": 0.2481}
EXPECTED_A_PLUS = [0.1310, 0.0970, 0.1155, 0.0725, 0.0211, 0.0176]
EXPECTED_ORDER = ["A1", "A2", "A3", "A4", "A5"]


def close(a, b):
    return abs(a - b) <= TOL


def main():
    result = compute(DATA)
    assert result["ok"] is True

    for code, expected in EXPECTED_V.items():
        actual = result["preferences"][code]
        assert close(actual, expected), f"V {code}: {actual:.4f} != {expected}"

    order = [row["code"] for row in result["ranking"]]
    assert order == EXPECTED_ORDER, f"Ranking salah: {order}"

    crit_order = [c["code"] for c in DATA["criteria"]]
    a_plus = [result["ideal_positive"][c] for c in crit_order]
    for actual, expected in zip(a_plus, EXPECTED_A_PLUS):
        assert close(actual, expected), f"A+: {a_plus} != {EXPECTED_A_PLUS}"

    # Uji juga jalur stdin/stdout seperti yang dipakai Laravel.
    proc = subprocess.run(
        [sys.executable, str(Path(__file__).resolve().parent / "topsis.py")],
        input=__import__("json").dumps(DATA),
        capture_output=True, text=True, timeout=30,
    )
    assert proc.returncode == 0, proc.stdout + proc.stderr
    via_cli = __import__("json").loads(proc.stdout)
    assert via_cli["ok"] is True
    assert close(via_cli["preferences"]["A1"], EXPECTED_V["A1"])

    # Uji penanganan error: nilai kosong harus menghasilkan pesan error.
    bad = {"criteria": DATA["criteria"], "alternatives": DATA["alternatives"],
           "scores": {"A1": {"C1": 5}}}
    proc = subprocess.run(
        [sys.executable, str(Path(__file__).resolve().parent / "topsis.py")],
        input=__import__("json").dumps(bad),
        capture_output=True, text=True, timeout=30,
    )
    assert proc.returncode == 1
    assert __import__("json").loads(proc.stdout)["ok"] is False

    print("Nilai preferensi (V):")
    for row in result["ranking"]:
        print(f"  Peringkat {row['rank']}: {row['code']} {row['name']} "
              f"V={row['value']:.4f}")
    print("A+ :", [round(v, 4) for v in a_plus])
    print("SEMUA UJI TOPSIS LULUS (toleransi 0.001), termasuk uji stdin/stdout dan error nilai kosong.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
