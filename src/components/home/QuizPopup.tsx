"use client";

import React, { useEffect, useState } from "react";
import { motion, AnimatePresence } from "framer-motion";
import { X, HeartHandshake } from "lucide-react";

const QuizPopup: React.FC = () => {
  const [open, setOpen] = useState(false);

  // نبيّنو البوب أب غير أول مرة يزور فيها الموقع (مرة وحدة)
  useEffect(() => {
    try {
      const seen = localStorage.getItem("gsar_parent_tip_seen");
      if (!seen) {
        const timer = setTimeout(() => setOpen(true), 2500);
        return () => clearTimeout(timer);
      }
    } catch {
      // إذا كان شي مشكل فـ localStorage نخليها تبان مرة
      setOpen(true);
    }
  }, []);

  const handleClose = () => {
    setOpen(false);
    try {
      localStorage.setItem("gsar_parent_tip_seen", "1");
    } catch {
      // ignore
    }
  };

  return (
    <AnimatePresence>
      {open && (
        <motion.div
          className="fixed z-40 inset-x-4 bottom-4 md:inset-auto md:bottom-6 md:right-6 flex justify-center md:justify-end"
          initial={{ opacity: 0, y: 20, scale: 0.96 }}
          animate={{ opacity: 1, y: 0, scale: 1 }}
          exit={{ opacity: 0, y: 20, scale: 0.96 }}
          transition={{ duration: 0.25, ease: [0.16, 1, 0.3, 1] }}
        >
          <div className="relative w-full max-w-sm rounded-2xl bg-white/95 border border-slate-200 shadow-xl backdrop-blur-md px-4 py-3 md:px-5 md:py-4">
            {/* زر الإغلاق */}
            <button
              onClick={handleClose}
              className="absolute -right-1 -top-1 h-6 w-6 rounded-full bg-slate-900 text-white flex items-center justify-center text-[10px] shadow-md hover:bg-black/80 transition"
            >
              <X className="h-3.5 w-3.5" />
            </button>

            <div className="flex items-start gap-3">
              <div className="mt-0.5 h-9 w-9 rounded-xl bg-sky-100 flex items-center justify-center text-sky-600">
                <HeartHandshake className="h-5 w-5" />
              </div>

              <div className="flex-1">
                <p className="text-xs font-semibold uppercase tracking-wide text-sky-600 mb-1">
                  Parents & école
                </p>

                <p className="text-sm font-semibold text-slate-900">
                  شراكتكم معنا هي سر نجاح طفلكم
                </p>

                <p className="text-xs text-slate-600 mt-1">خصصوا دقائق قليلة كل يوم لمتابعة يومه الدراسي، والحديث معه بهدوء، ومراجعة دفاتره دون ضغط
                </p>

                <div className="mt-2 flex flex-wrap gap-1.5">
                  <span className="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] text-slate-700">
                    • حوار يومي هادئ
                  </span>
                  <span className="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] text-slate-700">
                    • متابعة الدفاتر
                  </span>
                  <span className="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] text-slate-700">
                    • تواصل مع المدرسة
                  </span>
                </div>

                <div className="mt-3 flex items-center justify-between gap-2">
                  <a
                    href="#espace-parents"
                    onClick={handleClose}
                    className="text-[11px] md:text-xs font-medium text-sky-700 hover:text-sky-800 underline underline-offset-2"
                  >
                    voir l&apos;espace parents
                  </a>

                  <button
                    onClick={handleClose}
                    className="text-[11px] md:text-xs font-medium text-slate-500 hover:text-slate-700"
                  >
                    فهمت ✔
                  </button>
                </div>
              </div>
            </div>
          </div>
        </motion.div>
      )}
    </AnimatePresence>
  );
};

export default QuizPopup;
