import React from "react";
import { motion } from "framer-motion";

type Council = {
  level: string;
  president: string;
  vice: string;
};

const sectionFade = {
  hidden: { opacity: 0, y: 32 },
  visible: {
    opacity: 1,
    y: 0,
    transition: {
      duration: 0.6,
      ease: [0.16, 1, 0.3, 1] as [number, number, number, number],
    },
  },
};

const cardFade = {
  hidden: { opacity: 0, y: 18 },
  visible: {
    opacity: 1,
    y: 0,
    transition: {
      duration: 0.45,
      ease: [0.16, 1, 0.3, 1] as [number, number, number, number],
    },
  },
};

const classCouncils: Council[] = [
  { level: "2AC", president: "ريحانة شالبي", vice: "غالب مريم" },
  { level: "1AC", president: "صفادي ياسين", vice: "البدوي عمران" },
  { level: "CE6", president: "الشويلي آدم", vice: "بكر بنعالل" },
  { level: "CM2", president: "الحيمر حمزة", vice: "الغوزية جنات" },
  { level: "CE2", president: "دينانة ريتاج", vice: "غسان سلمان" },
  { level: "CE2", president: "آالء متفاطن", vice: "بنعالل عدنان" },
  { level: "CM1", president: "نافع عدنان", vice: "العور سعيدة" },
];

// WhatsApp SVG Icon (خفيف وبدون مكتبات إضافية)
function WhatsAppIcon({ className = "h-4 w-4" }: { className?: string }) {
  return (
    <svg
      className={className}
      viewBox="0 0 32 32"
      fill="currentColor"
      aria-hidden="true"
    >
      <path d="M19.11 17.44c-.26-.13-1.55-.77-1.79-.86-.24-.09-.42-.13-.6.13-.18.26-.69.86-.84 1.04-.16.18-.31.2-.57.07-.26-.13-1.12-.41-2.13-1.31-.79-.71-1.33-1.59-1.49-1.86-.16-.26-.02-.41.12-.54.12-.12.26-.31.39-.46.13-.16.18-.26.26-.44.09-.18.04-.33-.02-.46-.07-.13-.6-1.44-.82-1.97-.22-.53-.45-.46-.6-.47h-.52c-.18 0-.46.07-.7.33-.24.26-.92.9-.92 2.2 0 1.3.94 2.55 1.07 2.73.13.18 1.85 2.83 4.49 3.97.63.27 1.12.43 1.5.55.63.2 1.2.17 1.65.1.5-.07 1.55-.63 1.77-1.24.22-.61.22-1.14.16-1.24-.07-.11-.24-.18-.5-.31z" />
      <path d="M26.67 5.33A14.93 14.93 0 0 0 16 1C7.73 1 1 7.73 1 16c0 2.64.69 5.2 2 7.45L1 31l7.73-1.98A14.93 14.93 0 0 0 16 31c8.27 0 15-6.73 15-15 0-4.01-1.56-7.78-4.33-10.67zM16 28.5c-2.28 0-4.51-.62-6.45-1.8l-.46-.27-4.59 1.18 1.23-4.48-.3-.47A12.43 12.43 0 0 1 3.5 16C3.5 9.11 9.11 3.5 16 3.5c3.31 0 6.42 1.29 8.76 3.62A12.41 12.41 0 0 1 28.5 16c0 6.89-5.61 12.5-12.5 12.5z" />
    </svg>
  );
}

export default function ClassCouncilsSection() {
  const waNumberIntl = "212707649491"; // 0707649491
  const waMessage = encodeURIComponent(
    "السلام عليكم، أودّ الاستفسار بخصوص مجالس الأقسام وتتبع التلاميذ داخل المؤسسة."
  );

  return (
    <motion.section
      dir="rtl"
      className="w-full max-w-7xl mx-auto px-4 md:px-8 pb-10 md:pb-14 text-right"
      initial="hidden"
      whileInView="visible"
      viewport={{ once: true, amount: 0.25 }}
      variants={sectionFade}
    >
      <motion.div
        variants={cardFade}
        className="relative overflow-hidden rounded-3xl bg-white shadow-md border border-slate-100"
      >
        {/* خلفية ديكور خفيفة */}
        <div className="pointer-events-none absolute inset-0">
          <div className="absolute -top-20 -left-24 h-56 w-56 rounded-full bg-indigo-200/35 blur-3xl" />
          <div className="absolute top-10 -right-24 h-56 w-56 rounded-full bg-sky-200/35 blur-3xl" />
          <div className="absolute bottom-0 inset-x-0 h-20 bg-gradient-to-t from-white to-transparent" />
        </div>

        <div className="relative p-6 md:p-8">
          {/* Header */}
          <div className="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-6">
            <div className="max-w-2xl">
              <p className="inline-flex items-center gap-2 rounded-full bg-indigo-50 text-indigo-700 px-4 py-1 text-xs md:text-sm border border-indigo-100 mb-3">
                👥 تمثيل التلاميذ
              </p>

              <h2 className="text-2xl md:text-3xl font-bold text-slate-900">
                مجالس الأقسام للتلاميذ (2025/2026)
              </h2>

              <p className="text-sm md:text-base text-slate-600 mt-2 leading-relaxed">
                تُساهم مجالس الأقسام في ترسيخ ثقافة الحوار والمسؤولية داخل المؤسسة،
                عبر ممثلين عن التلاميذ ينقلون المقترحات والآراء بشكل منظّم،
                ويشاركون في دعم مناخ تربوي إيجابي.
              </p>
            </div>

            {/* Chips */}
            <div className="flex flex-wrap gap-2 text-xs md:text-sm">
              <span className="inline-flex items-center rounded-full bg-slate-900/5 text-slate-700 px-3 py-1 border border-slate-200">
                ✅ رئيس(ة) + نائب(ة)
              </span>
              <span className="inline-flex items-center rounded-full bg-slate-900/5 text-slate-700 px-3 py-1 border border-slate-200">
                🧭 حسب المستوى
              </span>
            </div>
          </div>

          {/* Cards */}
          <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            {classCouncils.map((c, index) => (
              <motion.div
                key={c.level}
                variants={cardFade}
                whileHover={{ y: -5 }}
                transition={{ type: "spring", stiffness: 260, damping: 18 }}
                className="rounded-2xl bg-slate-50 border border-slate-100 p-4 shadow-sm"
              >
                <div className="flex items-center justify-between mb-3">
                  <span className="inline-flex items-center gap-2 text-[11px] text-slate-500">
                    <span className="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-700 font-semibold">
                      {String(index + 1).padStart(2, "0")}
                    </span>
                    مجلس القسم
                  </span>

                  {/* نخلي level LTR باش ما يتقلبش */}
                  <span
                    dir="ltr"
                    className="inline-flex items-center rounded-full bg-slate-900 text-white px-3 py-1 text-xs font-semibold tracking-wide"
                  >
                    {c.level}
                  </span>
                </div>

                <div className="space-y-2">
                  <div className="rounded-xl bg-white border border-slate-100 p-3">
                    <p className="text-[11px] text-slate-500 mb-1">الرئيس(ة)</p>
                    <p className="text-sm font-semibold text-slate-900">
                      {c.president}
                    </p>
                  </div>

                  <div className="rounded-xl bg-white border border-slate-100 p-3">
                    <p className="text-[11px] text-slate-500 mb-1">
                      نائب(ة) الرئيس
                    </p>
                    <p className="text-sm font-semibold text-slate-900">
                      {c.vice}
                    </p>
                  </div>
                </div>
              </motion.div>
            ))}
          </div>

          {/* CTA / Note */}
          <div className="mt-6 rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-sky-50 border border-emerald-100 p-4 md:p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div className="max-w-2xl">
              <p className="text-xs md:text-sm text-slate-700 leading-relaxed">
                <span className="font-semibold text-slate-900">ملاحظة:</span>{" "}
                حرصاً على تعزيز التواصل بين الأسرة والمؤسسة، تضع إدارة المدرسة
                قناة تواصل مباشرة للإجابة عن استفساراتكم واستقبال ملاحظاتكم
                بخصوص مجالس الأقسام أو المتابعة التربوية للتلاميذ.
              </p>
              <p className="mt-1 text-[11px] md:text-xs text-slate-500">
                سيتم توجيهكم إلى واتساب مع رسالة جاهزة (يمكنكم تعديلها قبل الإرسال).
              </p>
            </div>

            <motion.a
              href={`https://wa.me/${waNumberIntl}?text=${waMessage}`}
              target="_blank"
              rel="noopener noreferrer"
              whileHover={{ y: -2 }}
              whileTap={{ scale: 0.96 }}
              className="inline-flex items-center gap-2 rounded-full bg-emerald-600 text-white px-4 py-2 text-xs md:text-sm font-semibold shadow-md hover:bg-emerald-700 transition"
            >
              <WhatsAppIcon className="h-4 w-4" />
              تواصل عبر واتساب
            </motion.a>
          </div>
        </div>
      </motion.div>
    </motion.section>
  );
}
