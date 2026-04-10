import React from "react";
import { MessageCircle } from "lucide-react";

const FloatingWhatsApp = () => {
  return (
    <a
      href="https://wa.me/212707649491"
      target="_blank"
      rel="noopener noreferrer"
      className="fixed bottom-5 right-4 md:bottom-6 md:right-6 z-50 group"
    >
      {/* الخلفية */}
      <div className="relative flex items-center gap-2 rounded-full bg-emerald-500 shadow-xl px-3 py-2 md:px-4 md:py-2.5 text-white hover:bg-emerald-600 transition-all duration-300 hover:-translate-y-0.5">
        <div className="h-9 w-9 md:h-10 md:w-10 rounded-full bg-white/10 flex items-center justify-center">
          <MessageCircle className="h-5 w-5 md:h-6 md:w-6" />
        </div>
        <span className="text-xs md:text-sm font-medium hidden sm:inline">
          Contacter via WhatsApp
        </span>

        {/* نبضة خفيفة */}
        <span className="absolute -z-10 inset-0 rounded-full blur-xl bg-emerald-400/60 opacity-60 group-hover:opacity-80 transition" />
      </div>
    </a>
  );
};

export default FloatingWhatsApp;
