import { integer, real, sqliteTable, text, uniqueIndex } from "drizzle-orm/sqlite-core";

export const criteria = sqliteTable("criteria", {
  id: integer("id").primaryKey({ autoIncrement: true }),
  code: text("code").notNull().unique(),
  name: text("name").notNull(),
  weight: real("weight").notNull().default(0),
  attribute: text("attribute", { enum: ["benefit", "cost"] }).notNull().default("benefit"),
  description: text("description").notNull().default(""),
  createdAt: integer("created_at", { mode: "timestamp_ms" }).notNull().$defaultFn(() => new Date()),
});

export const alternatives = sqliteTable("alternatives", {
  id: integer("id").primaryKey({ autoIncrement: true }),
  code: text("code").notNull().unique(),
  name: text("name").notNull(),
  description: text("description").notNull().default(""),
  createdAt: integer("created_at", { mode: "timestamp_ms" }).notNull().$defaultFn(() => new Date()),
});

export const scores = sqliteTable("scores", {
  id: integer("id").primaryKey({ autoIncrement: true }),
  alternativeId: integer("alternative_id").notNull().references(() => alternatives.id),
  criterionId: integer("criterion_id").notNull().references(() => criteria.id),
  value: real("value").notNull().default(0),
}, (t) => [
  uniqueIndex("scores_alt_crit_unique").on(t.alternativeId, t.criterionId),
]);

// Keep legacy table type for migration compatibility (dropped in migration 0002)
export const entries = sqliteTable("entries", {
  id: integer("id").primaryKey({ autoIncrement: true }),
  text: text("text").notNull(),
  createdAt: integer("created_at", { mode: "timestamp_ms" }).notNull().$defaultFn(() => new Date()),
});
