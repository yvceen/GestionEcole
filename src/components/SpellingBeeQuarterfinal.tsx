import { motion } from "framer-motion";
import { Sparkles, Trophy } from "lucide-react";

const data = [
  {
    level: "CE2 A",
    students: [
      "Lbti Arij",
      "Soufi Chahd",
      "Benghanou Islam",
      "Achkhinat M. Ali",
      "Alhnoud M. Nour",
      "Salman Ghassan",
    ],
  },
  {
    level: "CE2 B",
    students: [
      "Dikra Nasik",
      "Hidaya Kahlaoui",
      "Sarah Boulouah",
      "Ikram El Charki",
      "Alae Moutafatine",
      
    ],
  },
  {
    level: "CM1",
    students: [
      "Jannat Bendriaa",
      "Arij Haddioui",
      "Kawtar Fahmi",
      "Saida Elouar",
      "Adnane Nafia",
      "Abderrahmane El Hajji",
      "Yazid Aalouha",
    ],
  },
  {
    level: "CM2",
    students: [
      "Adam Jaak",
      "Ahmed Ait Sidi Mou",
      "Jannat El Ghozia",
      "Solaymane Ben Ghanou",
      "Hamza El Haimar",
      "Nour El Khttabi",
      "Rayhana Benzid",
      "Abdallah El Houat",
    ],
  },
  {
    level: "CE6",
    students: [
      "Hajar El Tamri",
      "Ikhlas Boughadi",
      "Mohamed Naouach",
      "Mohamed Taha Malah",
      "Idriss Abouzia",
      "Rayan Harchoui",
    ],
  },
  {
    level: "1AC",
    students: [
      "Mohamed Amine El Idrissi",
      "Yassine Safadi",
      "Maria El Kahi",
      "Safae El Ouadi",
      "Malak Bouhnik",
      "Imrane El Gueddari",
      "Nour Elhouda El Hrach",
    ],
  },
  {
    level: "2AC",
    students: [
      "Rayhana Chalabi",
      "Meryem Nakhla",
      "Marwa Mihfad",
      "Adam Mouni",
      "Amina Fahmi",
    ],
  },
];

const winners = [
  { level: "2AC", name: "Rihana Chalabi" },
  { level: "CM2", name: "Adam Ajaak" },
  { level: "CM1", name: "Arij Hadioui" },
];

export default function SpellingBeeQuarterfinal() {
  return (
    <motion.section
      initial={{ opacity: 0, y: 120 }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true }}
      transition={{ duration: 0.9, ease: "easeOut" }}
      className="py-24 bg-gradient-to-b from-blue-100 via-white to-blue-50 relative overflow-hidden"
    >
      {/* Background animation */}
      <motion.div
        animate={{ scale: [1, 1.3, 1], rotate: [0, 20, 0] }}
        transition={{ duration: 18, repeat: Infinity }}
        className="absolute -top-20 -left-20 w-96 h-96 bg-blue-300/30 rounded-full blur-3xl"
      />
      <motion.div
        animate={{ scale: [1, 1.4, 1], rotate: [0, -20, 0] }}
        transition={{ duration: 22, repeat: Infinity }}
        className="absolute bottom-0 right-0 w-96 h-96 bg-yellow-300/30 rounded-full blur-3xl"
      />

      <div className="relative max-w-7xl mx-auto px-4">
        <motion.h2
          initial={{ opacity: 0, y: -40 }}
          whileInView={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.7 }}
          className="text-4xl md:text-5xl font-extrabold text-center text-blue-800 mb-14"
        >
          🐝 Spelling Bee 2025/2026 <br />
          <span className="text-yellow-500 text-2xl font-semibold">
            Quarter Finalists
          </span>
        </motion.h2>

        <motion.div
          initial={{ opacity: 0, y: 32, scale: 0.97 }}
          whileInView={{ opacity: 1, y: 0, scale: 1 }}
          whileHover={{ y: -8 }}
          viewport={{ once: true, amount: 0.35 }}
          transition={{ duration: 0.75, ease: [0.16, 1, 0.3, 1] }}
          className="group relative max-w-4xl mx-auto mb-14"
        >
          <div className="absolute inset-0 rounded-[2rem] bg-gradient-to-r from-amber-300/25 via-yellow-200/10 to-blue-300/20 blur-2xl opacity-70 transition-opacity duration-500 group-hover:opacity-100" />

          <div className="relative overflow-hidden rounded-[2rem] border border-white/25 bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 shadow-[0_24px_80px_rgba(15,23,42,0.28)]">
            <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(250,204,21,0.16),transparent_32%),radial-gradient(circle_at_bottom_right,rgba(96,165,250,0.16),transparent_34%)]" />
            <div className="absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-white/70 to-transparent" />
            <motion.div
              initial={{ x: "-120%", opacity: 0 }}
              whileHover={{ x: "120%", opacity: 1 }}
              transition={{ duration: 1.1, ease: "easeInOut" }}
              className="pointer-events-none absolute inset-y-0 w-1/3 bg-gradient-to-r from-transparent via-white/12 to-transparent skew-x-[-20deg]"
            />

            <div className="relative p-6 md:p-8 lg:p-10">
              <div className="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
                <div className="max-w-2xl">
                  <div className="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-medium uppercase tracking-[0.24em] text-blue-100/90 backdrop-blur-sm">
                    <Sparkles className="h-3.5 w-3.5 text-amber-300" />
                    Featured Recognition
                  </div>

                  <div className="flex items-start gap-4">
                    <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-amber-300/25 bg-gradient-to-br from-amber-300/20 to-yellow-200/10 text-amber-200 shadow-[inset_0_1px_0_rgba(255,255,255,0.18)]">
                      <Trophy className="h-7 w-7" />
                    </div>

                    <div>
                      <h3 className="text-2xl md:text-3xl font-bold tracking-tight text-white">
                        Spelling Bee Competition - Winners
                      </h3>
                      <p className="mt-2 max-w-xl text-sm md:text-base leading-relaxed text-blue-100/80">
                        We proudly congratulate our outstanding winners.
                      </p>
                    </div>
                  </div>
                </div>

                <motion.div
                  initial={{ opacity: 0, y: 10 }}
                  whileHover={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.35, ease: "easeOut" }}
                  className="rounded-full border border-emerald-300/20 bg-white/10 px-4 py-2 text-xs md:text-sm font-medium text-emerald-100 backdrop-blur-sm shadow-lg shadow-emerald-950/20 md:self-start"
                >
                  Congratulations to our winners!
                </motion.div>
              </div>

              <div className="mt-8 grid gap-3">
                {winners.map((winner, index) => (
                  <motion.div
                    key={winner.level}
                    initial={{ opacity: 0, y: 18 }}
                    whileInView={{ opacity: 1, y: 0 }}
                    viewport={{ once: true, amount: 0.5 }}
                    transition={{
                      duration: 0.45,
                      delay: 0.12 + index * 0.08,
                      ease: [0.16, 1, 0.3, 1],
                    }}
                    whileHover={{ x: 4 }}
                    className="flex items-center justify-between gap-4 rounded-2xl border border-white/12 bg-white/10 px-4 py-3 text-left shadow-[inset_0_1px_0_rgba(255,255,255,0.08)] backdrop-blur-sm transition-colors duration-300 hover:bg-white/14"
                  >
                    <div className="flex items-center gap-3">
                      <div className="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-amber-300/90 to-yellow-200 text-sm font-bold text-slate-900 shadow-sm">
                        {index + 1}
                      </div>
                      <span className="inline-flex rounded-full border border-blue-200/20 bg-blue-200/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-blue-100">
                        {winner.level}
                      </span>
                    </div>

                    <div className="text-right">
                      <p className="text-base md:text-lg font-semibold text-white">
                        {winner.name}
                      </p>
                    </div>
                  </motion.div>
                ))}
              </div>
            </div>
          </div>
        </motion.div>

        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
          {data.map((group, i) => (
            <motion.div
              key={i}
              initial={{ opacity: 0, y: 40 }}
              whileInView={{ opacity: 1, y: 0 }}
              transition={{ delay: i * 0.15 }}
              whileHover={{ scale: 1.05 }}
              className="bg-white/80 backdrop-blur rounded-3xl shadow-xl p-6 border border-blue-100"
            >
              <h3 className="text-xl font-bold text-blue-700 mb-4 text-center">
                {group.level}
              </h3>

              <ul className="space-y-2">
                {group.students.map((student, idx) => (
                  <motion.li
                    key={idx}
                    initial={{ opacity: 0, x: -20 }}
                    whileInView={{ opacity: 1, x: 0 }}
                    transition={{ delay: idx * 0.05 }}
                    whileHover={{ x: 6 }}
                    className="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl px-4 py-2 text-gray-800"
                  >
                    {student}
                  </motion.li>
                ))}
              </ul>
            </motion.div>
          ))}
        </div>
      </div>
    </motion.section>
  );
}
