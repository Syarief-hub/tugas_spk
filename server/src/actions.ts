import { defineAction, z, type ActionsModule } from "@hatch/space-sdk";
import { asc, eq } from "drizzle-orm";
import * as schema from "./schema";

const criterionOut = z.object({
  id: z.number(),
  code: z.string(),
  name: z.string(),
  weight: z.number(),
  attribute: z.string(),
  description: z.string(),
});
const alternativeOut = z.object({
  id: z.number(),
  code: z.string(),
  name: z.string(),
  description: z.string(),
});
const scoreOut = z.object({
  id: z.number(),
  alternativeId: z.number(),
  criterionId: z.number(),
  value: z.number(),
});

export const Actions = {
  getData: defineAction({
    description: "Mengambil semua kriteria, alternatif, dan nilai matriks keputusan.",
    request: z.object({}),
    response: z.object({
      criteria: z.array(criterionOut),
      alternatives: z.array(alternativeOut),
      scores: z.array(scoreOut),
    }),
    async handler(ctx) {
      const db = ctx.db<typeof schema>();
      const [crit, alt, sc] = await Promise.all([
        db.select().from(schema.criteria).orderBy(asc(schema.criteria.id)),
        db.select().from(schema.alternatives).orderBy(asc(schema.alternatives.id)),
        db.select().from(schema.scores),
      ]);
      return {
        criteria: crit.map(c => ({ id: c.id, code: c.code, name: c.name, weight: c.weight, attribute: c.attribute, description: c.description })),
        alternatives: alt.map(a => ({ id: a.id, code: a.code, name: a.name, description: a.description })),
        scores: sc.map(s => ({ id: s.id, alternativeId: s.alternativeId, criterionId: s.criterionId, value: s.value })),
      };
    },
  }),

  addCriterion: defineAction({
    description: "Menambah kriteria baru.",
    request: z.object({
      code: z.string().trim().min(1).max(10),
      name: z.string().trim().min(1).max(120),
      weight: z.number().min(0).max(1000),
      attribute: z.enum(["benefit", "cost"]),
      description: z.string().max(500).default(""),
    }),
    response: z.object({ id: z.number() }),
    async handler(ctx, args) {
      const db = ctx.db<typeof schema>();
      const res = await db.insert(schema.criteria).values({ code: args.code, name: args.name, weight: args.weight, attribute: args.attribute, description: args.description }).returning({ id: schema.criteria.id });
      const row = res[0]; if (!row) throw new Error("Gagal menambah kriteria");
      ctx.invalidateQueries();
      return { id: row.id };
    },
  }),

  updateCriterion: defineAction({
    description: "Mengubah kriteria yang sudah ada.",
    request: z.object({
      id: z.number(),
      code: z.string().trim().min(1).max(10),
      name: z.string().trim().min(1).max(120),
      weight: z.number().min(0).max(1000),
      attribute: z.enum(["benefit", "cost"]),
      description: z.string().max(500).default(""),
    }),
    response: z.object({ ok: z.literal(true) }),
    async handler(ctx, args): Promise<{ ok: true }> {
      const db = ctx.db<typeof schema>();
      await db.update(schema.criteria).set({ code: args.code, name: args.name, weight: args.weight, attribute: args.attribute, description: args.description }).where(eq(schema.criteria.id, args.id));
      ctx.invalidateQueries();
      return { ok: true };
    },
  }),

  deleteCriterion: defineAction({
    description: "Menghapus kriteria beserta nilainya.",
    request: z.object({ id: z.number() }),
    response: z.object({ ok: z.literal(true) }),
    async handler(ctx, args): Promise<{ ok: true }> {
      const db = ctx.db<typeof schema>();
      await db.delete(schema.scores).where(eq(schema.scores.criterionId, args.id));
      await db.delete(schema.criteria).where(eq(schema.criteria.id, args.id));
      ctx.invalidateQueries();
      return { ok: true };
    },
  }),

  addAlternative: defineAction({
    description: "Menambah alternatif fitur SIAT baru.",
    request: z.object({
      code: z.string().trim().min(1).max(10),
      name: z.string().trim().min(1).max(160),
      description: z.string().max(600).default(""),
    }),
    response: z.object({ id: z.number() }),
    async handler(ctx, args) {
      const db = ctx.db<typeof schema>();
      const res = await db.insert(schema.alternatives).values({ code: args.code, name: args.name, description: args.description }).returning({ id: schema.alternatives.id });
      const row = res[0]; if (!row) throw new Error("Gagal menambah alternatif");
      ctx.invalidateQueries();
      return { id: row.id };
    },
  }),

  updateAlternative: defineAction({
    description: "Mengubah alternatif yang sudah ada.",
    request: z.object({
      id: z.number(),
      code: z.string().trim().min(1).max(10),
      name: z.string().trim().min(1).max(160),
      description: z.string().max(600).default(""),
    }),
    response: z.object({ ok: z.literal(true) }),
    async handler(ctx, args): Promise<{ ok: true }> {
      const db = ctx.db<typeof schema>();
      await db.update(schema.alternatives).set({ code: args.code, name: args.name, description: args.description }).where(eq(schema.alternatives.id, args.id));
      ctx.invalidateQueries();
      return { ok: true };
    },
  }),

  deleteAlternative: defineAction({
    description: "Menghapus alternatif beserta nilainya.",
    request: z.object({ id: z.number() }),
    response: z.object({ ok: z.literal(true) }),
    async handler(ctx, args): Promise<{ ok: true }> {
      const db = ctx.db<typeof schema>();
      await db.delete(schema.scores).where(eq(schema.scores.alternativeId, args.id));
      await db.delete(schema.alternatives).where(eq(schema.alternatives.id, args.id));
      ctx.invalidateQueries();
      return { ok: true };
    },
  }),

  setScore: defineAction({
    description: "Mengisi atau mengubah satu sel nilai pada matriks keputusan.",
    request: z.object({
      alternativeId: z.number(),
      criterionId: z.number(),
      value: z.number().min(0).max(1000000),
    }),
    response: z.object({ ok: z.literal(true) }),
    async handler(ctx, args): Promise<{ ok: true }> {
      const db = ctx.db<typeof schema>();
      const existing = await db.select().from(schema.scores).where(eq(schema.scores.alternativeId, args.alternativeId));
      const found = existing.find(s => s.criterionId === args.criterionId);
      if (found) {
        await db.update(schema.scores).set({ value: args.value }).where(eq(schema.scores.id, found.id));
      } else {
        await db.insert(schema.scores).values({ alternativeId: args.alternativeId, criterionId: args.criterionId, value: args.value });
      }
      ctx.invalidateQueries();
      return { ok: true };
    },
  }),

  calculate: defineAction({
    description: "Menghitung TOPSIS lengkap: normalisasi, terbobot, solusi ideal, jarak, preferensi, dan peringkat.",
    request: z.object({}),
    response: z.object({
      ready: z.boolean(),
      message: z.string(),
      normalizedWeights: z.array(z.number()),
      divisors: z.array(z.number()),
      normalized: z.array(z.array(z.number())),
      weighted: z.array(z.array(z.number())),
      idealPositive: z.array(z.number()),
      idealNegative: z.array(z.number()),
      results: z.array(z.object({
        alternativeId: z.number(),
        code: z.string(),
        name: z.string(),
        dPlus: z.number(),
        dMinus: z.number(),
        preference: z.number(),
        rank: z.number(),
      })),
    }),
    async handler(ctx) {
      const db = ctx.db<typeof schema>();
      const crit = await db.select().from(schema.criteria).orderBy(asc(schema.criteria.id));
      const alt = await db.select().from(schema.alternatives).orderBy(asc(schema.alternatives.id));
      const sc = await db.select().from(schema.scores);

      if (crit.length === 0 || alt.length === 0) {
        return { ready: false, message: "Tambahkan minimal 1 kriteria dan 1 alternatif terlebih dahulu.", normalizedWeights: [], divisors: [], normalized: [], weighted: [], idealPositive: [], idealNegative: [], results: [] };
      }
      const totalWeight = crit.reduce((s, c) => s + c.weight, 0);
      if (totalWeight <= 0) {
        return { ready: false, message: "Total bobot kriteria masih 0. Isi bobot terlebih dahulu.", normalizedWeights: [], divisors: [], normalized: [], weighted: [], idealPositive: [], idealNegative: [], results: [] };
      }
      // Build matrix X [alt][crit]
      const scoreMap = new Map<string, number>();
      sc.forEach(s => scoreMap.set(`${s.alternativeId}-${s.criterionId}`, s.value));
      const X: number[][] = alt.map(a => crit.map(c => scoreMap.get(`${a.id}-${c.id}`) ?? 0));

      const normalizedWeights = crit.map(c => c.weight / totalWeight);
      const divisors = crit.map((_, j) => Math.sqrt(X.reduce((sum, row) => sum + Math.pow(row[j] ?? 0, 2), 0)));
      const normalized = X.map(row => row.map((v, j) => {
        const d = divisors[j] ?? 0;
        return d === 0 ? 0 : v / d;
      }));
      const weighted = normalized.map(row => row.map((v, j) => v * (normalizedWeights[j] ?? 0)));

      const idealPositive = crit.map((c, j) => {
        const col = weighted.map(r => r[j] ?? 0);
        return c.attribute === "benefit" ? Math.max(...col) : Math.min(...col);
      });
      const idealNegative = crit.map((c, j) => {
        const col = weighted.map(r => r[j] ?? 0);
        return c.attribute === "benefit" ? Math.min(...col) : Math.max(...col);
      });

      const rawResults = alt.map((a, i) => {
        const row = weighted[i] ?? [];
        const dPlus = Math.sqrt(row.reduce((sum, v, j) => sum + Math.pow(v - (idealPositive[j] ?? 0), 2), 0));
        const dMinus = Math.sqrt(row.reduce((sum, v, j) => sum + Math.pow(v - (idealNegative[j] ?? 0), 2), 0));
        const denom = dPlus + dMinus;
        const preference = denom === 0 ? 0 : dMinus / denom;
        return { alternativeId: a.id, code: a.code, name: a.name, dPlus, dMinus, preference, rank: 0 };
      });
      const sorted = [...rawResults].sort((a, b) => b.preference - a.preference);
      sorted.forEach((r, idx) => { r.rank = idx + 1; });
      // Return in rank order
      return {
        ready: true,
        message: "Perhitungan berhasil.",
        normalizedWeights,
        divisors,
        normalized,
        weighted,
        idealPositive,
        idealNegative,
        results: sorted,
      };
    },
  }),
} satisfies ActionsModule;
