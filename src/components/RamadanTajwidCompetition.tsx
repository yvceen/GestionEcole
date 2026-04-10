import { motion } from "framer-motion";
import { MoonStar, Sparkles, Trophy } from "lucide-react";

const winners = [
  {
    place: "1st Place",
    name: "Bakr Benalal",
    accent: "from-amber-300 to-yellow-200",
    prominent: true,
  },
  {
    place: "2nd Place",
    name: "Wissal El Ouadi",
    accent: "from-emerald-300 to-teal-200",
  },
  {
    place: "3rd Place",
    name: "Ahmad Ait Sidi",
    accent: "from-sky-300 to-blue-200",
  },
];

export default function RamadanTajwidCompetition() {
  return (
    <motion.section
      initial={{ opacity: 0, y: 36, scale: 0.98 }}
      whileInView={{ opacity: 1, y: 0, scale: 1 }}
      viewport={{ once: true, amount: 0.3 }}
      transition={{ duration: 0.8, ease: [0.16, 1, 0.3, 1] }}
      className="relative py-10 md:py-14"
    >
      <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
        <motion.div
          whileHover={{ y: -8 }}
          transition={{ duration: 0.35, ease: "easeOut" }}
          className="group relative mx-auto max-w-5xl"
        >
          <div className="absolute inset-0 rounded-[2rem] bg-gradient-to-r from-emerald-400/20 via-amber-200/10 to-sky-300/15 blur-2xl opacity-80 transition-opacity duration-500 group-hover:opacity-100" />

          <div className="relative overflow-hidden rounded-[2rem] border border-emerald-950/10 bg-gradient-to-br from-emerald-950 via-slate-950 to-blue-950 shadow-[0_28px_90px_rgba(3,7,18,0.24)] transition-shadow duration-500 group-hover:shadow-[0_34px_110px_rgba(3,7,18,0.34)]">
            <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(250,204,21,0.18),transparent_30%),radial-gradient(circle_at_bottom_right,rgba(16,185,129,0.16),transparent_34%)]" />
            <div className="absolute inset-x-12 top-0 h-px bg-gradient-to-r from-transparent via-amber-100/70 to-transparent" />
            <div className="absolute -left-14 top-10 h-40 w-40 rounded-full border border-amber-100/10 bg-amber-200/5 blur-sm" />
            <div className="absolute right-8 top-8 h-20 w-20 rounded-full border border-white/10 bg-white/5" />
            <div className="absolute right-14 top-16 h-2 w-2 rounded-full bg-amber-200/80 shadow-[0_0_18px_rgba(252,211,77,0.85)]" />
            <div className="absolute right-24 top-10 h-1.5 w-1.5 rounded-full bg-emerald-200/80 shadow-[0_0_14px_rgba(167,243,208,0.7)]" />

            <motion.div
              animate={{ y: [0, -5, 0] }}
              transition={{ duration: 5.5, repeat: Infinity, ease: "easeInOut" }}
              className="pointer-events-none absolute left-8 top-8 text-amber-200/80"
            >
              <MoonStar className="h-8 w-8" />
            </motion.div>

            <motion.div
              initial={{ x: "-120%", opacity: 0 }}
              whileHover={{ x: "120%", opacity: 1 }}
              transition={{ duration: 1.2, ease: "easeInOut" }}
              className="pointer-events-none absolute inset-y-0 w-1/3 bg-gradient-to-r from-transparent via-white/10 to-transparent skew-x-[-20deg]"
            />

            <div className="relative grid gap-8 p-6 md:p-8 lg:grid-cols-[1.15fr,0.85fr] lg:p-10">
              <div className="relative">
                <div className="rounded-[1.75rem] rounded-t-[3rem] border border-white/10 bg-white/8 p-6 backdrop-blur-sm shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] md:p-8">
                  <div className="mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-100/10 bg-emerald-100/10 px-3 py-1.5 text-[11px] font-medium uppercase tracking-[0.28em] text-emerald-100/85">
                    <Sparkles className="h-3.5 w-3.5 text-amber-200" />
                    Ramadan Highlight
                  </div>

                  <div className="flex items-start gap-4">
                    <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-amber-200/20 bg-gradient-to-br from-amber-200/20 to-yellow-100/10 text-amber-100 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]">
                      <Trophy className="h-7 w-7" />
                    </div>

                    <div>
                      <h3 className="text-2xl md:text-3xl font-bold tracking-tight text-white">
                        Ramadan Tajwid Al-Quran Competition
                      </h3>
                      <p className="mt-3 max-w-2xl text-sm md:text-base leading-relaxed text-emerald-50/80">
                        We are proud to honor our students who excelled in the Tajwid Al-Quran competition during Ramadan.
                      </p>
                    </div>
                  </div>

                  <div className="mt-8 grid gap-3 sm:grid-cols-3">
                    {[
                      "Spiritual Excellence",
                      "Ramadan Recognition",
                      "Tajwid Achievement",
                    ].map((label) => (
                      <div
                        key={label}
                        className="rounded-2xl border border-white/10 bg-white/8 px-4 py-3 text-center text-xs font-medium tracking-[0.18em] text-emerald-50/85 uppercase"
                      >
                        {label}
                      </div>
                    ))}
                  </div>
                </div>
              </div>

              <div className="flex flex-col justify-between gap-4">
                <motion.div
                  initial={{ opacity: 0, y: 10 }}
                  whileHover={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.35, ease: "easeOut" }}
                  className="self-start rounded-full border border-amber-100/20 bg-white/10 px-4 py-2 text-xs md:text-sm font-medium text-amber-50 backdrop-blur-sm shadow-lg shadow-amber-950/10"
                >
                  Congratulations to our Tajwid winners
                </motion.div>

                <div className="grid gap-3">
                  {winners.map((winner, index) => (
                    <motion.div
                      key={winner.place}
                      initial={{ opacity: 0, y: 18 }}
                      whileInView={{ opacity: 1, y: 0 }}
                      viewport={{ once: true, amount: 0.5 }}
                      transition={{
                        duration: 0.45,
                        delay: 0.14 + index * 0.08,
                        ease: [0.16, 1, 0.3, 1],
                      }}
                      whileHover={{ x: 4 }}
                      className={`relative overflow-hidden rounded-[1.5rem] border backdrop-blur-sm ${
                        winner.prominent
                          ? "border-amber-200/30 bg-gradient-to-r from-amber-100/18 via-white/12 to-amber-100/10 px-5 py-5 shadow-[0_12px_36px_rgba(245,158,11,0.12)]"
                          : "border-white/10 bg-white/10 px-4 py-4 shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]"
                      }`}
                    >
                      <div className="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-transparent via-amber-200/70 to-transparent opacity-80" />
                      <div className="flex items-center justify-between gap-4">
                        <div className="flex items-center gap-3">
                          <div
                            className={`flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br ${winner.accent} text-sm font-bold text-slate-950 shadow-sm`}
                          >
                            {index + 1}
                          </div>
                          <div>
                            <p className="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-50/70">
                              {winner.place}
                            </p>
                            <p
                              className={`mt-1 font-semibold ${
                                winner.prominent
                                  ? "text-lg md:text-xl text-white"
                                  : "text-base md:text-lg text-white/95"
                              }`}
                            >
                              {winner.name}
                            </p>
                          </div>
                        </div>

                        <div className="hidden sm:flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/10 text-amber-100">
                          <MoonStar className="h-5 w-5" />
                        </div>
                      </div>
                    </motion.div>
                  ))}
                </div>

                <div className="rounded-2xl border border-emerald-50/10 bg-emerald-50/10 px-4 py-3 text-sm leading-relaxed text-emerald-50/80 backdrop-blur-sm">
                  A refined celebration of memorization, recitation, and Tajwid excellence during the blessed month of Ramadan.
                </div>
              </div>
            </div>
          </div>
        </motion.div>
      </div>
    </motion.section>
  );
}
