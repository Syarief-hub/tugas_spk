import { useMemo, useState } from "react";
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { SafeAreaTopScrim } from "@hatch/space-sdk/client";
import { api, type ApiResponse } from "./api";
import { actionFields } from "@hatch/space-sdk/fields" with { type: "macro" };
import type { Actions } from "../../server/src/actions";

const FIELDS = actionFields<typeof Actions>();

type Data = ApiResponse<typeof api, "getData">;
type Calc = ApiResponse<typeof api, "calculate">;
type Tab = "peringkat" | "kriteria" | "alternatif" | "matriks" | "hitung" | "panduan";

function fmt(n: number, d = 4) { return n.toFixed(d); }
function fmtPct(n: number) { return `${(n * 100).toFixed(2)}%`; }

export function App() {
  const qc = useQueryClient();
  const [tab, setTab] = useState<Tab>("peringkat");
  const dataQ = useQuery({ queryKey: ["data"], queryFn: () => api.getData({}) });
  const calcQ = useQuery({ queryKey: ["calc"], queryFn: () => api.calculate({}), enabled: !!dataQ.data });

  const criteria = dataQ.data?.criteria ?? [];
  const alternatives = dataQ.data?.alternatives ?? [];
  const scores = dataQ.data?.scores ?? [];
  const calc: Calc | undefined = calcQ.data;
  const totalWeight = criteria.reduce((s, c) => s + c.weight, 0);
  const filledCells = scores.length;
  const totalCells = criteria.length * alternatives.length;
  const isReady = criteria.length >= 2 && alternatives.length >= 2 && totalWeight > 0 && filledCells >= totalCells && totalCells > 0;

  const invalidate = () => { qc.invalidateQueries({ queryKey: ["data"] }); qc.invalidateQueries({ queryKey: ["calc"] }); };

  // --- Criterion form state ---
  const [cCode, setCCode] = useState("");
  const [cName, setCName] = useState("");
  const [cWeight, setCWeight] = useState("20");
  const [cAttr, setCAttr] = useState<"benefit" | "cost">("benefit");
  const [cDesc, setCDesc] = useState("");
  const [editCritId, setEditCritId] = useState<number | null>(null);
  const [cError, setCError] = useState("");

  const addCrit = useMutation({ mutationFn: async () => editCritId ? await api.updateCriterion({ id: editCritId, code: cCode, name: cName, weight: Number(cWeight) || 0, attribute: cAttr, description: cDesc }) : await api.addCriterion({ code: cCode, name: cName, weight: Number(cWeight) || 0, attribute: cAttr, description: cDesc }), onSuccess: () => { invalidate(); setCCode(""); setCName(""); setCDesc(""); setEditCritId(null); setCError(""); }, onError: (e) => setCError(e instanceof Error ? e.message : "Gagal menyimpan kriteria") });
  const delCrit = useMutation({ mutationFn: (id: number) => api.deleteCriterion({ id }), onSuccess: invalidate });

  // --- Alternative form ---
  const [aCode, setACode] = useState("");
  const [aName, setAName] = useState("");
  const [aDesc, setADesc] = useState("");
  const [editAltId, setEditAltId] = useState<number | null>(null);
  const [aError, setAError] = useState("");
  const addAlt = useMutation({ mutationFn: async () => editAltId ? await api.updateAlternative({ id: editAltId, code: aCode, name: aName, description: aDesc }) : await api.addAlternative({ code: aCode, name: aName, description: aDesc }), onSuccess: () => { invalidate(); setACode(""); setAName(""); setADesc(""); setEditAltId(null); setAError(""); }, onError: (e) => setAError(e instanceof Error ? e.message : "Gagal menyimpan alternatif") });
  const delAlt = useMutation({ mutationFn: (id: number) => api.deleteAlternative({ id }), onSuccess: invalidate });

  const setScoreMut = useMutation({ mutationFn: (v: { alternativeId: number; criterionId: number; value: number }) => api.setScore(v), onSuccess: invalidate });

  const scoreMap = useMemo(() => {
    const m = new Map<string, number>();
    scores.forEach(s => m.set(`${s.alternativeId}-${s.criterionId}`, s.value));
    return m;
  }, [scores]);

  const nextCritCode = `C${criteria.length + 1}`;
  const nextAltCode = `A${alternatives.length + 1}`;

  function downloadCSV() {
    if (!calc?.ready) return;
    const rows = [["Peringkat", "Kode", "Alternatif", "D+", "D-", "Nilai Preferensi (V)"], ...calc.results.map(r => [String(r.rank), r.code, r.name, fmt(r.dPlus, 6), fmt(r.dMinus, 6), fmt(r.preference, 6)])];
    const csv = rows.map(r => r.map(c => `"${String(c).replaceAll('"', '""')}"`).join(",")).join("\n");
    const blob = new Blob([csv], { type: "text/csv;charset=utf-8" });
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a"); a.href = url; a.download = "hasil-topsis-siat.csv"; a.click(); URL.revokeObjectURL(url);
  }
  function downloadMatrixCSV() {
    const header = ["Alternatif", ...criteria.map(c => `${c.code} - ${c.name}`)];
    const rows = alternatives.map(a => [ `${a.code} - ${a.name}`, ...criteria.map(c => String(scoreMap.get(`${a.id}-${c.id}`) ?? "")) ]);
    const csv = [header, ...rows].map(r => r.map(c => `"${String(c).replaceAll('"', '""')}"`).join(",")).join("\n");
    const blob = new Blob([csv], { type: "text/csv;charset=utf-8" });
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a"); a.href = url; a.download = "matriks-keputusan-siat.csv"; a.click(); URL.revokeObjectURL(url);
  }

  if (dataQ.isPending) return <div className="min-h-screen bg-[var(--bg)] flex items-center justify-center"><p className="text-[var(--dim)]">Memuat aplikasi SPK…</p></div>;
  if (dataQ.error) return <div className="min-h-screen bg-[var(--bg)] p-6"><p className="text-red-600 dark:text-red-400">Gagal memuat data. Coba muat ulang halaman.</p></div>;

  const tabs: { id: Tab; label: string }[] = [
    { id: "peringkat", label: "🏆 Peringkat" },
    { id: "kriteria", label: "Kriteria" },
    { id: "alternatif", label: "Alternatif" },
    { id: "matriks", label: "Matriks" },
    { id: "hitung", label: "Perhitungan" },
    { id: "panduan", label: "Panduan" },
  ];

  return (
    <div className="min-h-screen bg-[var(--bg)] text-[var(--text)]">
      <SafeAreaTopScrim backgroundColor="var(--bg)" />
      <div className="max-w-6xl mx-auto px-4 pb-24">
        {/* Header - thesis title as content heading */}
        <header className="pt-6 pb-5 border-b-2 border-[var(--text)]">
          <p className="font-mono-d text-[11px] tracking-[0.18em] uppercase text-[var(--accent)] font-semibold">Sistem Pendukung Keputusan • Metode TOPSIS</p>
          <h1 className="font-serif-d text-[28px] leading-[1.15] md:text-[38px] font-bold mt-2">Penentuan Prioritas Perbaikan Fitur Sistem Informasi Akademik Terpadu (SIAT)</h1>
          <p className="text-sm text-[var(--dim)] mt-3 max-w-2xl leading-relaxed">Aplikasi ini menghitung peringkat prioritas perbaikan fitur SIAT dari kriteria &amp; alternatif hasil kuesioner. Semua kriteria, bobot, atribut benefit/cost, dan nilai dapat ditambah dan diubah kapan saja — perhitungan TOPSIS diperbarui otomatis.</p>
          <div className="flex flex-wrap gap-2 mt-4 no-print">
            <button onClick={downloadCSV} disabled={!calc?.ready} className="px-4 py-2 rounded-full bg-[var(--invert-bg)] text-[var(--invert-fg)] text-sm font-semibold disabled:opacity-40" aria-label="Unduh CSV hasil peringkat">⬇ Unduh Hasil (CSV)</button>
            <button onClick={downloadMatrixCSV} disabled={criteria.length === 0} className="px-4 py-2 rounded-full border border-[var(--border)] bg-[var(--surface)] text-sm font-semibold disabled:opacity-40" aria-label="Unduh CSV matriks keputusan">Unduh Matriks (CSV)</button>
            <button onClick={() => window.print()} className="px-4 py-2 rounded-full border border-[var(--border)] bg-[var(--surface)] text-sm font-semibold" aria-label="Cetak laporan">🖨 Cetak Laporan</button>
          </div>
        </header>

        {/* Stats strip */}
        <div className="grid grid-cols-2 md:grid-cols-4 gap-3 mt-5">
          {[
            { label: "Kriteria", value: String(criteria.length), sub: criteria.length < 6 ? "Saran tugas: minimal 6" : "Memenuhi saran ≥6" },
            { label: "Alternatif / Fitur", value: String(alternatives.length), sub: alternatives.length < 4 ? "Saran tugas: minimal 4" : "Memenuhi saran ≥4" },
            { label: "Total Bobot", value: `${totalWeight}`, sub: totalWeight === 100 ? "✓ Total 100 — ideal" : totalWeight > 0 ? `Dinormalisasi otomatis ke 100%` : "Belum diisi" },
            { label: "Matriks Terisi", value: totalCells ? `${filledCells}/${totalCells}` : "—", sub: isReady ? "✓ Siap dihitung" : "Lengkapi semua sel" },
          ].map(s => (
            <div key={s.label} className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-4">
              <p className="text-[11px] uppercase tracking-wider text-[var(--dim)] font-semibold">{s.label}</p>
              <p className="font-mono-d text-2xl font-semibold mt-1">{s.value}</p>
              <p className="text-xs text-[var(--dim)] mt-1">{s.sub}</p>
            </div>
          ))}
        </div>

        {!isReady && (
          <div className="mt-4 bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 rounded-2xl p-4 text-sm leading-relaxed">
            <strong>Langkah pengisian:</strong> 1) Tambahkan kriteria di tab <button className="underline font-semibold" onClick={() => setTab("kriteria")}>Kriteria</button> — 2) Tambahkan fitur SIAT di tab <button className="underline font-semibold" onClick={() => setTab("alternatif")}>Alternatif</button> — 3) Isi semua nilai di tab <button className="underline font-semibold" onClick={() => setTab("matriks")}>Matriks</button>. Peringkat akan muncul otomatis di bawah.
            {calc && !calc.ready && calc.message ? <span className="block mt-1 text-[var(--dim)]">{calc.message}</span> : null}
          </div>
        )}

        {/* Tabs */}
        <nav className="flex gap-2 mt-6 overflow-x-auto pb-1 no-print" aria-label="Navigasi utama">
          {tabs.map(t => (
            <button key={t.id} onClick={() => setTab(t.id)} aria-label={`Tab ${t.label}`} className={`whitespace-nowrap px-4 py-2 rounded-full text-sm font-semibold border ${tab === t.id ? "bg-[var(--invert-bg)] text-[var(--invert-fg)] border-[var(--invert-bg)]" : "bg-[var(--surface)] border-[var(--border)]"}`}>{t.label}</button>
          ))}
        </nav>

        {/* ===== PERINGKAT ===== */}
        {tab === "peringkat" && (
          <section className="mt-6">
            <h2 className="font-serif-d text-2xl font-bold">Peringkat Prioritas Perbaikan</h2>
            <p className="text-sm text-[var(--dim)] mt-1">Diurutkan dari Nilai Preferensi (V) tertinggi. Semakin dekat V ke 1, semakin dekat alternatif ke solusi ideal positif — itulah yang diprioritaskan diperbaiki lebih dulu.</p>
            {calc?.ready && calc.results.length > 0 ? (
              <div className="mt-5 space-y-3">
                {calc.results.map((r, idx) => (
                  <article key={r.alternativeId} className={`bg-[var(--surface)] border rounded-2xl p-4 md:p-5 ${idx === 0 ? "border-[var(--accent)] border-2 shadow-sm" : "border-[var(--border)]"}`}>
                    <div className="flex items-start gap-4">
                      <div className={`shrink-0 w-11 h-11 rounded-full flex items-center justify-center font-mono-d font-bold text-lg ${idx === 0 ? "bg-[var(--accent)] text-[var(--on-accent)]" : "bg-[var(--surface2)]"}`}>{r.rank}</div>
                      <div className="flex-1 min-w-0">
                        <div className="flex flex-wrap items-baseline gap-2">
                          <span className="font-mono-d text-xs font-semibold bg-[var(--surface2)] px-2 py-0.5 rounded">{r.code}</span>
                          <h3 className="font-semibold text-base md:text-lg leading-snug">{r.name}</h3>
                          {idx === 0 && <span className="text-xs font-bold text-[var(--accent)] uppercase tracking-wide">★ Prioritas Utama</span>}
                        </div>
                        <div className="mt-3 h-3 bg-[var(--surface2)] rounded-full overflow-hidden" role="img" aria-label={`Nilai preferensi ${fmt(r.preference)}`}>
                          <div className="h-full rounded-full" style={{ width: `${Math.max(4, r.preference * 100)}%`, background: idx === 0 ? "var(--accent)" : "var(--text)", opacity: idx === 0 ? 1 : 0.55 }} />
                        </div>
                        <div className="flex flex-wrap gap-x-5 gap-y-1 mt-2 font-mono-d text-xs md:text-sm text-[var(--dim)]">
                          <span>V = <strong className="text-[var(--text)]">{fmt(r.preference)}</strong></span>
                          <span>D+ = {fmt(r.dPlus)}</span>
                          <span>D− = {fmt(r.dMinus)}</span>
                        </div>
                        {idx === 0 && <p className="text-sm mt-3 leading-relaxed bg-[var(--surface2)] rounded-xl p-3"><strong>Rekomendasi:</strong> Fitur <strong>{r.name}</strong> menjadi prioritas perbaikan pertama karena memiliki nilai preferensi tertinggi ({fmt(r.preference)}), artinya paling dekat dengan solusi ideal positif dan paling jauh dari solusi ideal negatif berdasarkan seluruh kriteria dan bobot saat ini.</p>}
                      </div>
                    </div>
                  </article>
                ))}
              </div>
            ) : (
              <div className="mt-5 bg-[var(--surface)] border border-dashed border-[var(--border)] rounded-2xl p-8 text-center">
                <p className="text-4xl">📊</p>
                <p className="font-semibold mt-3">Belum ada peringkat</p>
                <p className="text-sm text-[var(--dim)] mt-1 max-w-md mx-auto">Kamu masih mengumpulkan kriteria &amp; alternatif dari kuesioner — itu tidak masalah. Begitu kriteria, alternatif, dan matriks terisi lengkap, peringkat TOPSIS akan tampil di sini secara otomatis.</p>
              </div>
            )}

            {criteria.length > 0 && (
              <div className="mt-8 bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5">
                <h3 className="font-semibold">Bobot Kriteria (setelah normalisasi)</h3>
                <div className="mt-3 space-y-2">
                  {criteria.map((c, i) => {
                    const nw = calc?.normalizedWeights[i] ?? (totalWeight ? c.weight / totalWeight : 0);
                    return (
                      <div key={c.id} className="flex items-center gap-3 text-sm">
                        <span className="font-mono-d text-xs w-8 shrink-0">{c.code}</span>
                        <span className="w-36 md:w-52 truncate">{c.name}</span>
                        <div className="flex-1 h-2.5 bg-[var(--surface2)] rounded-full overflow-hidden"><div className="h-full bg-[var(--accent)] rounded-full" style={{ width: `${nw * 100}%` }} /></div>
                        <span className="font-mono-d text-xs w-16 text-right">{fmtPct(nw)}</span>
                        <span className={`text-[11px] font-bold px-2 py-0.5 rounded-full ${c.attribute === "benefit" ? "bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300" : "bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300"}`}>{c.attribute === "benefit" ? "Benefit" : "Cost"}</span>
                      </div>
                    );
                  })}
                </div>
              </div>
            )}
          </section>
        )}

        {/* ===== KRITERIA ===== */}
        {tab === "kriteria" && (
          <section className="mt-6 grid md:grid-cols-[1fr_360px] gap-6 items-start">
            <div>
              <h2 className="font-serif-d text-2xl font-bold">Kriteria Penilaian</h2>
              <p className="text-sm text-[var(--dim)] mt-1">Kriteria berasal dari hasil kuesioner. <strong>Benefit</strong> = semakin besar nilai semakin baik. <strong>Cost</strong> = semakin kecil nilai semakin baik (mis. biaya / waktu perbaikan). Bobot boleh diisi skala persen (total 100) atau skala lain — sistem menormalisasi otomatis.</p>
              <div className="mt-4 space-y-3">
                {criteria.length === 0 && <div className="bg-[var(--surface)] border border-dashed border-[var(--border)] rounded-2xl p-6 text-center text-sm text-[var(--dim)]">Belum ada kriteria. Tambahkan kriteria pertama dari formulir di samping — contoh arah kriteria untuk SIAT: tingkat urgensi, jumlah pengguna terdampak, frekuensi keluhan, dampak ke proses akademik, biaya perbaikan (cost), dan kompleksitas/waktu perbaikan (cost). Itu hanya contoh arah, bukan data — sesuaikan dengan hasil kuesionermu.</div>}
                {criteria.map(c => (
                  <div key={c.id} className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-4 flex gap-3">
                    <span className="font-mono-d font-bold bg-[var(--invert-bg)] text-[var(--invert-fg)] px-2.5 py-1 rounded-lg h-fit text-sm">{c.code}</span>
                    <div className="flex-1 min-w-0">
                      <p className="font-semibold">{c.name}</p>
                      {c.description && <p className="text-sm text-[var(--dim)] mt-0.5">{c.description}</p>}
                      <p className="font-mono-d text-xs mt-2 text-[var(--dim)]">Bobot: {c.weight} • {c.attribute === "benefit" ? "Benefit ↑" : "Cost ↓"} • Normalisasi: {totalWeight ? fmtPct(c.weight / totalWeight) : "—"}</p>
                    </div>
                    <div className="flex flex-col gap-1 no-print">
                      <button aria-label={`Ubah kriteria ${c.code}`} className="text-xs font-semibold px-3 py-1.5 rounded-full border border-[var(--border)]" onClick={() => { setEditCritId(c.id); setCCode(c.code); setCName(c.name); setCWeight(String(c.weight)); setCAttr(c.attribute as "benefit" | "cost"); setCDesc(c.description); }}>Ubah</button>
                      <button aria-label={`Hapus kriteria ${c.code}`} className="text-xs font-semibold px-3 py-1.5 rounded-full border border-red-200 text-red-600 dark:border-red-900 dark:text-red-400" onClick={() => { if (confirm(`Hapus kriteria ${c.code} ${c.name}? Nilai terkait juga terhapus.`)) delCrit.mutate(c.id); }}>Hapus</button>
                    </div>
                  </div>
                ))}
              </div>
            </div>
            <form className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 no-print" onSubmit={(e) => { e.preventDefault(); if (!cCode.trim() || !cName.trim()) { setCError("Kode dan nama kriteria wajib diisi."); return; } addCrit.mutate(); }}>
              <h3 className="font-semibold">{editCritId ? "Ubah Kriteria" : "Tambah Kriteria"}</h3>
              <label htmlFor="ccode" className="block text-xs font-semibold mt-4 mb-1">Kode</label>
              <input id="ccode" aria-label="Kode kriteria" {...FIELDS.addCriterion.code} value={cCode} onChange={e => setCCode(e.target.value)} placeholder={nextCritCode} className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent font-mono-d" />
              <label htmlFor="cname" className="block text-xs font-semibold mt-3 mb-1">Nama Kriteria</label>
              <input id="cname" aria-label="Nama kriteria" {...FIELDS.addCriterion.name} value={cName} onChange={e => setCName(e.target.value)} placeholder="cth. Tingkat Urgensi Perbaikan" className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent" />
              <div className="grid grid-cols-2 gap-3 mt-3">
                <div>
                  <label htmlFor="cweight" className="block text-xs font-semibold mb-1">Bobot</label>
                  <input id="cweight" aria-label="Bobot kriteria" type="number" {...FIELDS.addCriterion.weight} value={cWeight} onChange={e => setCWeight(e.target.value)} className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent font-mono-d" />
                </div>
                <div>
                  <label htmlFor="cattr" className="block text-xs font-semibold mb-1">Atribut</label>
                  <select id="cattr" aria-label="Atribut kriteria" value={cAttr} onChange={e => setCAttr(e.target.value as "benefit" | "cost")} className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent">
                    <option value="benefit">Benefit</option>
                    <option value="cost">Cost</option>
                  </select>
                </div>
              </div>
              <label htmlFor="cdesc" className="block text-xs font-semibold mt-3 mb-1">Pedoman / Keterangan Skor (opsional)</label>
              <textarea id="cdesc" aria-label="Keterangan kriteria" {...FIELDS.addCriterion.description} value={cDesc} onChange={e => setCDesc(e.target.value)} placeholder="cth. Skor 1 = tidak mendesak … 5 = sangat mendesak, mengganggu KRS" rows={3} className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent text-sm" />
              {cError && <p className="text-sm text-red-600 dark:text-red-400 mt-2">{cError}</p>}
              <div className="flex gap-2 mt-4">
                <button type="submit" disabled={addCrit.isPending} className="flex-1 bg-[var(--accent)] text-[var(--on-accent)] font-semibold py-2.5 rounded-xl disabled:opacity-50" aria-label="Simpan kriteria">{addCrit.isPending ? "Menyimpan…" : editCritId ? "Simpan Perubahan" : "＋ Tambah Kriteria"}</button>
                {editCritId && <button type="button" className="px-4 border border-[var(--border)] rounded-xl font-semibold" aria-label="Batal ubah kriteria" onClick={() => { setEditCritId(null); setCCode(""); setCName(""); setCDesc(""); }}>Batal</button>}
              </div>
              <p className="text-xs text-[var(--dim)] mt-3">Total bobot saat ini: <strong className="font-mono-d">{totalWeight}</strong>. Jika total = 100, normalisasi = bobot ÷ 100.</p>
            </form>
          </section>
        )}

        {/* ===== ALTERNATIF ===== */}
        {tab === "alternatif" && (
          <section className="mt-6 grid md:grid-cols-[1fr_360px] gap-6 items-start">
            <div>
              <h2 className="font-serif-d text-2xl font-bold">Alternatif — Fitur SIAT yang Dinilai</h2>
              <p className="text-sm text-[var(--dim)] mt-1">Setiap alternatif adalah satu fitur SIAT yang menjadi kandidat perbaikan, sesuai hasil kuesioner / observasi masalah.</p>
              <div className="mt-4 space-y-3">
                {alternatives.length === 0 && <div className="bg-[var(--surface)] border border-dashed border-[var(--border)] rounded-2xl p-6 text-center text-sm text-[var(--dim)]">Belum ada alternatif. Tambahkan fitur SIAT pertama dari formulir di samping — mis. fitur yang sering dikeluhkan dari hasil kuesionermu.</div>}
                {alternatives.map(a => (
                  <div key={a.id} className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-4 flex gap-3">
                    <span className="font-mono-d font-bold bg-[var(--surface2)] px-2.5 py-1 rounded-lg h-fit text-sm">{a.code}</span>
                    <div className="flex-1 min-w-0">
                      <p className="font-semibold">{a.name}</p>
                      {a.description && <p className="text-sm text-[var(--dim)] mt-0.5">{a.description}</p>}
                    </div>
                    <div className="flex flex-col gap-1 no-print">
                      <button aria-label={`Ubah alternatif ${a.code}`} className="text-xs font-semibold px-3 py-1.5 rounded-full border border-[var(--border)]" onClick={() => { setEditAltId(a.id); setACode(a.code); setAName(a.name); setADesc(a.description); }}>Ubah</button>
                      <button aria-label={`Hapus alternatif ${a.code}`} className="text-xs font-semibold px-3 py-1.5 rounded-full border border-red-200 text-red-600 dark:border-red-900 dark:text-red-400" onClick={() => { if (confirm(`Hapus alternatif ${a.code} ${a.name}?`)) delAlt.mutate(a.id); }}>Hapus</button>
                    </div>
                  </div>
                ))}
              </div>
            </div>
            <form className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 no-print" onSubmit={(e) => { e.preventDefault(); if (!aCode.trim() || !aName.trim()) { setAError("Kode dan nama alternatif wajib diisi."); return; } addAlt.mutate(); }}>
              <h3 className="font-semibold">{editAltId ? "Ubah Alternatif" : "Tambah Alternatif"}</h3>
              <label htmlFor="acode" className="block text-xs font-semibold mt-4 mb-1">Kode</label>
              <input id="acode" aria-label="Kode alternatif" {...FIELDS.addAlternative.code} value={aCode} onChange={e => setACode(e.target.value)} placeholder={nextAltCode} className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent font-mono-d" />
              <label htmlFor="aname" className="block text-xs font-semibold mt-3 mb-1">Nama Fitur SIAT</label>
              <input id="aname" aria-label="Nama alternatif" {...FIELDS.addAlternative.name} value={aName} onChange={e => setAName(e.target.value)} placeholder="cth. Fitur KRS Online" className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent" />
              <label htmlFor="adesc" className="block text-xs font-semibold mt-3 mb-1">Deskripsi Masalah (opsional)</label>
              <textarea id="adesc" aria-label="Deskripsi alternatif" {...FIELDS.addAlternative.description} value={aDesc} onChange={e => setADesc(e.target.value)} placeholder="Keluhan / masalah yang ditemukan dari kuesioner…" rows={3} className="w-full border border-[var(--border)] rounded-xl px-3 py-2 bg-transparent text-sm" />
              {aError && <p className="text-sm text-red-600 dark:text-red-400 mt-2">{aError}</p>}
              <div className="flex gap-2 mt-4">
                <button type="submit" disabled={addAlt.isPending} className="flex-1 bg-[var(--accent)] text-[var(--on-accent)] font-semibold py-2.5 rounded-xl disabled:opacity-50" aria-label="Simpan alternatif">{addAlt.isPending ? "Menyimpan…" : editAltId ? "Simpan Perubahan" : "＋ Tambah Alternatif"}</button>
                {editAltId && <button type="button" className="px-4 border border-[var(--border)] rounded-xl font-semibold" aria-label="Batal ubah alternatif" onClick={() => { setEditAltId(null); setACode(""); setAName(""); setADesc(""); }}>Batal</button>}
              </div>
            </form>
          </section>
        )}

        {/* ===== MATRIKS ===== */}
        {tab === "matriks" && (
          <section className="mt-6">
            <h2 className="font-serif-d text-2xl font-bold">Matriks Keputusan (X)</h2>
            <p className="text-sm text-[var(--dim)] mt-1 max-w-3xl">Isi nilai setiap fitur untuk setiap kriteria sesuai pedoman skor kuesionermu (umumnya skala 1–5, tapi aplikasi menerima angka berapa pun). Nilai tersimpan otomatis saat kamu keluar dari sel (blur / Enter). Sel kosong dihitung sebagai 0.</p>
            {(criteria.length === 0 || alternatives.length === 0) ? (
              <div className="mt-5 bg-[var(--surface)] border border-dashed border-[var(--border)] rounded-2xl p-8 text-center text-sm text-[var(--dim)]">Matriks membutuhkan minimal 1 kriteria dan 1 alternatif. Tambahkan dulu di tab Kriteria &amp; Alternatif.</div>
            ) : (
              <div className="mt-5 bg-[var(--surface)] border border-[var(--border)] rounded-2xl overflow-x-auto">
                <table className="w-full text-sm min-w-[560px]">
                  <thead>
                    <tr className="bg-[var(--surface2)] text-left">
                      <th className="p-3 font-semibold sticky left-0 bg-[var(--surface2)]">Alternatif</th>
                      {criteria.map(c => <th key={c.id} className="p-3 text-center"><span className="font-mono-d font-bold">{c.code}</span><span className="block text-[11px] font-normal text-[var(--dim)] max-w-[110px] truncate mx-auto">{c.name}</span><span className={`inline-block mt-1 text-[10px] font-bold px-1.5 py-0.5 rounded ${c.attribute === "benefit" ? "bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-200" : "bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200"}`}>{c.attribute}</span></th>)}
                    </tr>
                  </thead>
                  <tbody>
                    {alternatives.map(a => (
                      <tr key={a.id} className="border-t border-[var(--border)]">
                        <td className="p-3 sticky left-0 bg-[var(--surface)]"><span className="font-mono-d text-xs font-bold mr-2">{a.code}</span><span className="font-medium">{a.name}</span></td>
                        {criteria.map(c => {
                          const val = scoreMap.get(`${a.id}-${c.id}`);
                          return (
                            <td key={c.id} className="p-2 text-center">
                              <input aria-label={`Nilai ${a.code} untuk ${c.code}`} type="number" {...FIELDS.setScore.value} step="any" defaultValue={val ?? ""} placeholder="—"
                                className="w-20 text-center font-mono-d border border-[var(--border)] rounded-lg py-2 bg-transparent focus:border-[var(--accent)] outline-none"
                                onBlur={(e) => { const v = e.target.value === "" ? 0 : Number(e.target.value); if (!Number.isNaN(v) && v !== (val ?? 0)) setScoreMut.mutate({ alternativeId: a.id, criterionId: c.id, value: v }); }}
                                onKeyDown={(e) => { if (e.key === "Enter") (e.target as HTMLInputElement).blur(); }} />
                            </td>
                          );
                        })}
                      </tr>
                    ))}
                  </tbody>
                </table>
                <p className="p-3 text-xs text-[var(--dim)] border-t border-[var(--border)]">Terisi {filledCells} dari {totalCells} sel • {setScoreMut.isPending ? "Menyimpan…" : "Semua perubahan tersimpan di basis data."}</p>
              </div>
            )}
          </section>
        )}

        {/* ===== PERHITUNGAN ===== */}
        {tab === "hitung" && (
          <section className="mt-6 space-y-8">
            <div>
              <h2 className="font-serif-d text-2xl font-bold">Perhitungan TOPSIS — Langkah demi Langkah</h2>
              <p className="text-sm text-[var(--dim)] mt-1 max-w-3xl">Bagian ini adalah bukti perhitungan untuk laporan &amp; demo. Cocokkan dengan hitungan manual / spreadsheet pembandingmu — angkanya harus sama.</p>
            </div>
            {!calc?.ready ? (
              <div className="bg-[var(--surface)] border border-dashed border-[var(--border)] rounded-2xl p-8 text-center text-sm text-[var(--dim)]">{calc?.message ?? "Lengkapi kriteria, alternatif, bobot, dan matriks terlebih dahulu."}</div>
            ) : (
              <>
                <Step num="1" title="Matriks Keputusan (X)" desc="Nilai awal dari tab Matriks.">
                  <MatrixTable criteria={criteria} alternatives={alternatives} values={alternatives.map(a => criteria.map(c => scoreMap.get(`${a.id}-${c.id}`) ?? 0))} digits={2} />
                </Step>
                <Step num="2" title="Normalisasi Matriks (R)" desc="Rumus: rᵢⱼ = xᵢⱼ / √( Σ xᵢⱼ² ). Pembagi per kriteria:" extra={calc.divisors.map((d, i) => `${criteria[i]?.code}=${fmt(d)}`).join("  •  ")}>
                  <MatrixTable criteria={criteria} alternatives={alternatives} values={calc.normalized} digits={4} />
                </Step>
                <Step num="3" title="Matriks Ternormalisasi Terbobot (Y)" desc="Rumus: yᵢⱼ = wⱼ × rᵢⱼ, dengan wⱼ = bobot ternormalisasi (total = 1).">
                  <MatrixTable criteria={criteria} alternatives={alternatives} values={calc.weighted} digits={4} />
                </Step>
                <Step num="4" title="Solusi Ideal Positif (A⁺) & Negatif (A⁻)" desc="Benefit: A⁺ = max, A⁻ = min. Cost: A⁺ = min, A⁻ = max — diambil dari matriks Y.">
                  <div className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl overflow-x-auto">
                    <table className="w-full text-sm min-w-[480px]">
                      <thead><tr className="bg-[var(--surface2)] text-left"><th className="p-3">Solusi</th>{criteria.map(c => <th key={c.id} className="p-3 text-center font-mono-d">{c.code}</th>)}</tr></thead>
                      <tbody className="font-mono-d">
                        <tr className="border-t border-[var(--border)]"><td className="p-3 font-sans font-semibold text-[var(--accent)]">A⁺ (ideal positif)</td>{calc.idealPositive.map((v, i) => <td key={i} className="p-3 text-center">{fmt(v)}</td>)}</tr>
                        <tr className="border-t border-[var(--border)]"><td className="p-3 font-sans font-semibold text-[var(--amber)]">A⁻ (ideal negatif)</td>{calc.idealNegative.map((v, i) => <td key={i} className="p-3 text-center">{fmt(v)}</td>)}</tr>
                      </tbody>
                    </table>
                  </div>
                </Step>
                <Step num="5" title="Jarak ke Solusi Ideal & Nilai Preferensi (V)" desc="D⁺ = √( Σ (yᵢⱼ − A⁺ⱼ)² ) • D⁻ = √( Σ (yᵢⱼ − A⁻ⱼ)² ) • V = D⁻ / (D⁺ + D⁻). Peringkat = V terbesar.">
                  <div className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl overflow-x-auto">
                    <table className="w-full text-sm min-w-[480px]">
                      <thead><tr className="bg-[var(--surface2)] text-left"><th className="p-3">Alternatif</th><th className="p-3 text-center">D⁺</th><th className="p-3 text-center">D⁻</th><th className="p-3 text-center">V (Preferensi)</th><th className="p-3 text-center">Peringkat</th></tr></thead>
                      <tbody>
                        {[...calc.results].sort((a, b) => a.code.localeCompare(b.code)).map(r => (
                          <tr key={r.alternativeId} className="border-t border-[var(--border)]">
                            <td className="p-3"><span className="font-mono-d text-xs font-bold mr-2">{r.code}</span>{r.name}</td>
                            <td className="p-3 text-center font-mono-d">{fmt(r.dPlus)}</td>
                            <td className="p-3 text-center font-mono-d">{fmt(r.dMinus)}</td>
                            <td className="p-3 text-center font-mono-d font-bold">{fmt(r.preference)}</td>
                            <td className="p-3 text-center"><span className="font-mono-d font-bold bg-[var(--surface2)] px-2 py-1 rounded">{r.rank}</span></td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </Step>
                <div className="bg-[var(--invert-bg)] text-[var(--invert-fg)] rounded-2xl p-5">
                  <p className="text-xs uppercase tracking-widest opacity-70 font-semibold">Kesimpulan / Rekomendasi</p>
                  <p className="mt-2 leading-relaxed">Prioritas perbaikan pertama adalah <strong>{calc.results[0]?.name} ({calc.results[0]?.code})</strong> dengan nilai preferensi <strong className="font-mono-d">{calc.results[0] ? fmt(calc.results[0].preference) : "—"}</strong>. Urutan lengkap: {calc.results.map(r => `${r.rank}. ${r.name} (${fmt(r.preference)})`).join(" → ")}.</p>
                  <p className="text-sm opacity-80 mt-2">Catatan keterbatasan: aplikasi ini menghasilkan urutan prioritas, bukan keputusan final — hasil tetap perlu divalidasi dengan ketersediaan tim, anggaran, dan kebijakan kampus. Coba ubah satu bobot di tab Kriteria untuk uji sensitivitas: amati apakah peringkat berubah, lalu catat untuk bab pembahasan laporanmu.</p>
                </div>
              </>
            )}
          </section>
        )}

        {/* ===== PANDUAN ===== */}
        {tab === "panduan" && (
          <section className="mt-6 max-w-3xl">
            <h2 className="font-serif-d text-2xl font-bold">Panduan Metode TOPSIS</h2>
            <div className="mt-4 space-y-4 text-sm leading-relaxed">
              <div className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5">
                <h3 className="font-semibold text-base">Apa itu TOPSIS?</h3>
                <p className="mt-1 text-[var(--dim)]">Technique for Order of Preference by Similarity to Ideal Solution (Hwang &amp; Yoon, 1981). Prinsipnya: alternatif terbaik adalah yang paling dekat dengan solusi ideal positif (nilai terbaik di semua kriteria) dan paling jauh dari solusi ideal negatif (nilai terburuk).</p>
              </div>
              <div className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5 font-mono-d text-[13px] space-y-2">
                <p>1. Normalisasi: rᵢⱼ = xᵢⱼ / √(Σᵢ xᵢⱼ²)</p>
                <p>2. Terbobot: yᵢⱼ = wⱼ · rᵢⱼ</p>
                <p>3. A⁺ⱼ = max yᵢⱼ (benefit) / min yᵢⱼ (cost); A⁻ kebalikannya</p>
                <p>4. D⁺ᵢ = √(Σⱼ (yᵢⱼ−A⁺ⱼ)²); D⁻ᵢ = √(Σⱼ (yᵢⱼ−A⁻ⱼ)²)</p>
                <p>5. Preferensi: Vᵢ = D⁻ᵢ / (D⁺ᵢ + D⁻ᵢ) → peringkat dari V terbesar</p>
              </div>
              <div className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-5">
                <h3 className="font-semibold text-base">Alur pakai untuk tugas besarmu</h3>
                <ol className="list-decimal ml-5 mt-2 space-y-1.5 text-[var(--dim)]">
                  <li>Selesaikan kuesioner → tetapkan kriteria final (disarankan ≥6) dan daftar fitur SIAT (≥4).</li>
                  <li>Tentukan bobot tiap kriteria dari hasil kuesioner (mis. rata-rata kepentingan responden) dan atribut benefit/cost-nya, beserta alasannya untuk laporan.</li>
                  <li>Buat pedoman skor 1–5 per kriteria, lalu isi Matriks Keputusan.</li>
                  <li>Bandingkan hasil tab Perhitungan dengan hitungan spreadsheet manualmu — wajib sama.</li>
                  <li>Lakukan uji sensitivitas: ubah satu bobot ±10–20%, catat perubahan peringkat untuk bab pengujian.</li>
                  <li>Unduh CSV / cetak halaman ini sebagai lampiran laporan.</li>
                </ol>
              </div>
            </div>
          </section>
        )}

        <footer className="mt-12 pt-4 border-t border-[var(--border)] text-xs text-[var(--dim)] flex flex-wrap justify-between gap-2">
          <span>SPK Prioritas Perbaikan Fitur SIAT — Metode TOPSIS • Data tersimpan di basis data aplikasi</span>
          <span className="font-mono-d">{criteria.length} kriteria • {alternatives.length} alternatif • Total bobot {totalWeight}</span>
        </footer>
      </div>
    </div>
  );
}

function Step({ num, title, desc, extra, children }: { num: string; title: string; desc: string; extra?: string; children: React.ReactNode }) {
  return (
    <div>
      <div className="flex items-baseline gap-3">
        <span className="font-mono-d font-bold text-[var(--on-accent)] bg-[var(--accent)] w-7 h-7 rounded-full flex items-center justify-center text-sm shrink-0 self-center">{num}</span>
        <div>
          <h3 className="font-semibold text-lg">{title}</h3>
          <p className="text-sm text-[var(--dim)]">{desc}</p>
          {extra && <p className="font-mono-d text-xs mt-1 text-[var(--dim)]">{extra}</p>}
        </div>
      </div>
      <div className="mt-3">{children}</div>
    </div>
  );
}

function MatrixTable({ criteria, alternatives, values, digits }: { criteria: Data["criteria"]; alternatives: Data["alternatives"]; values: number[][]; digits: number }) {
  return (
    <div className="bg-[var(--surface)] border border-[var(--border)] rounded-2xl overflow-x-auto">
      <table className="w-full text-sm min-w-[520px]">
        <thead><tr className="bg-[var(--surface2)] text-left"><th className="p-3">Alternatif</th>{criteria.map(c => <th key={c.id} className="p-3 text-center font-mono-d">{c.code}</th>)}</tr></thead>
        <tbody className="font-mono-d">
          {alternatives.map((a, i) => (
            <tr key={a.id} className="border-t border-[var(--border)]">
              <td className="p-3 font-sans"><span className="font-mono-d text-xs font-bold mr-2">{a.code}</span>{a.name}</td>
              {(values[i] ?? []).map((v, j) => <td key={j} className="p-3 text-center">{fmt(v, digits)}</td>)}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
