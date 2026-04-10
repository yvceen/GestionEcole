"use client";
import React, { useState } from "react";
import { motion, AnimatePresence } from "framer-motion";

const questions = [
  {
    id: "fournitures",
    fr: "Avez-vous préparé les fournitures scolaires de votre enfant ?",
    ar: "هل قمتم بتحضير اللوازم المدرسية لطفلكم ؟",
  },
  {
    id: "horaires",
    fr: "Connaissez-vous les horaires exacts de votre enfant (matin / après-midi) ?",
    ar: "هل تعرفون التوقيت الدراسي لطفلكم (صباح / مساء) ؟",
  },
  {
    id: "contact",
    fr: "Avez-vous enregistré les numéros de l’école et de la vie scolaire ?",
    ar: "هل سجلتم أرقام هاتف المؤسسة و الحياة المدرسية ؟",
  },
  {
    id: "espace",
    fr: "Votre enfant dispose-t-il d’un coin calme à la maison pour faire ses devoirs ?",
    ar: "هل يتوفر طفلكم على مكان هادئ في البيت لإنجاز واجباته ؟",
  },
  {
    id: "sommeil",
    fr: "Votre enfant a-t-il un horaire de sommeil régulier pendant la semaine ?",
    ar: "هل لدى طفلكم وقت نوم منتظم خلال أيام الدراسة ؟",
  },
];

type Answer = "yes" | "no" | null;

const QuizParents: React.FC = () => {
  const [step, setStep] = useState(0);
  const [answers, setAnswers] = useState<Answer[]>(
    Array(questions.length).fill(null)
  );
  const [finished, setFinished] = useState(false);

  const currentQuestion = questions[step];
  const total = questions.length;
  const answeredYes = answers.filter((a) => a === "yes").length;
  const progress = Math.round(((step + (finished ? 1 : 0)) / total) * 100);

  const handleAnswer = (value: Answer) => {
    const updated = [...answers];
    updated[step] = value;
    setAnswers(updated);
  };

  const handleNext = () => {
    if (step < total - 1) {
      setStep((s) => s + 1);
    } else {
      setFinished(true);
    }
  };

  const handlePrev = () => {
    if (finished) {
      setFinished(false);
      setStep(total - 1);
    } else if (step > 0) {
      setStep((s) => s - 1);
    }
  };

  const canNext = answers[step] !== null || finished;

  const getResult = () => {
    const ratio = answeredYes / total;
    if (ratio === 1) {
      return {
        title: "جاهزون بشكل ممتاز ! 🎓",
        fr: "Vous êtes très bien préparés pour la rentrée.",
        detail:
          "استمروا على هذا النهج، طفلكم يستفيد من متابعة جيدة وتنظيم في البيت.",
        color: "bg-emerald-50 border-emerald-200 text-emerald-900",
      };
    }
    if (ratio >= 0.6) {
      return {
        title: "جاهزون بنسبة جيدة 👍",
        fr: "Vous êtes sur la bonne voie.",
        detail:
          "تبقى بعض التفاصيل الصغيرة لتحسين الاستعداد، يمكن لفريق المؤسسة مساعدتكم عند الحاجة.",
        color: "bg-sky-50 border-sky-200 text-sky-900",
      };
    }
    return {
      title: "مازال هناك متسع للتحسين 🙂",
      fr: "Il reste encore quelques points à préparer.",
      detail:
        "لا تقلقوا، يمكنكم تجهيز ما تبقى خطوة بخطوة، والأهم هو التواصل المستمر مع طفلكم و مع المدرسة.",
      color: "bg-amber-50 border-amber-200 text-amber-900",
    };
  };

  const result = getResult();

  return (
    <div className="w-full max-w-3xl mx-auto">
      {/* Progress */}
      <div className="mb-4">
        <div className="flex items-center justify-between text-xs md:text-sm text-slate-500 mb-1">
          <span>
            سؤال {finished ? total : step + 1} / {total}
          </span>
          <span>{progress}%</span>
        </div>
        <div className="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
          <div
            className="h-full rounded-full bg-sky-500 transition-all"
            style={{ width: `${progress}%` }}
          />
        </div>
      </div>

      <AnimatePresence mode="wait">
        {!finished ? (
          <motion.div
            key={currentQuestion.id}
            initial={{ opacity: 0, y: 12 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -12 }}
            transition={{ duration: 0.25 }}
            className="space-y-4"
          >
            <div>
              <p className="text-base md:text-lg font-semibold text-slate-900 mb-1">
                {currentQuestion.ar}
              </p>
              <p className="text-sm md:text-base text-slate-600">
                {currentQuestion.fr}
              </p>
            </div>

            <div className="flex flex-wrap gap-3">
              <button
                type="button"
                onClick={() => handleAnswer("yes")}
                className={`rounded-full px-4 py-2 text-xs md:text-sm font-medium border transition ${
                  answers[step] === "yes"
                    ? "bg-emerald-500 text-white border-emerald-500 shadow-sm"
                    : "bg-white text-slate-800 border-slate-200 hover:bg-slate-50"
                }`}
              >
                نعم / Oui
              </button>
              <button
                type="button"
                onClick={() => handleAnswer("no")}
                className={`rounded-full px-4 py-2 text-xs md:text-sm font-medium border transition ${
                  answers[step] === "no"
                    ? "bg-amber-500 text-white border-amber-500 shadow-sm"
                    : "bg-white text-slate-800 border-slate-200 hover:bg-slate-50"
                }`}
              >
                ليس بعد / Pas encore
              </button>
            </div>
          </motion.div>
        ) : (
          <motion.div
            key="result"
            initial={{ opacity: 0, y: 12 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -12 }}
            transition={{ duration: 0.25 }}
            className={`mt-4 rounded-2xl border p-4 md:p-5 ${result.color}`}
          >
            <h3 className="text-base md:text-lg font-semibold mb-1">
              {result.title}
            </h3>
            <p className="text-xs md:text-sm opacity-90 mb-1">{result.fr}</p>
            <p className="text-xs md:text-sm opacity-90">{result.detail}</p>
          </motion.div>
        )}
      </AnimatePresence>

      {/* Navigation */}
      <div className="mt-6 flex items-center justify-between gap-3">
        <button
          type="button"
          onClick={handlePrev}
          disabled={step === 0 && !finished}
          className="rounded-full border border-slate-200 px-4 py-1.5 text-xs md:text-sm text-slate-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-slate-50 transition"
        >
          ⬅ رجوع
        </button>

        {!finished && (
          <button
            type="button"
            onClick={handleNext}
            disabled={!canNext}
            className="rounded-full bg-sky-600 text-white px-5 py-1.5 text-xs md:text-sm font-semibold shadow-md hover:bg-sky-700 disabled:opacity-50 disabled:cursor-not-allowed transition"
          >
            سؤال التالي ➜
          </button>
        )}

        {finished && (
          <button
            type="button"
            onClick={() => {
              setFinished(false);
              setStep(0);
              setAnswers(Array(questions.length).fill(null));
            }}
            className="rounded-full bg-slate-900 text-white px-5 py-1.5 text-xs md:text-sm font-semibold shadow-md hover:bg-black transition"
          >
            إعادة الاختبار 🔁
          </button>
        )}
      </div>
    </div>
  );
};

export default QuizParents;
