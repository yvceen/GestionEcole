import { Toaster } from "@/components/ui/toaster";
import { Toaster as Sonner } from "@/components/ui/sonner";
import { TooltipProvider } from "@/components/ui/tooltip";
import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import { BrowserRouter, Routes, Route } from "react-router-dom";

// Pages
import Index from "./pages/Index";
import Etablissement from "./pages/Etablissement";
import Activites from "./pages/Activites";
import Evenements from "./pages/Evenements";
import InfosPratiques from "./pages/InfosPratiques";
import Contact from "./pages/Contact";
import NotFound from "./pages/NotFound";

// Components
import ScrollToTop from "./components/ScrollToTop";
import Navbar from "./components/layout/Navbar";
import AdmissionsWelcomeModal from "./components/AdmissionsWelcomeModal";


const queryClient = new QueryClient();

const App = () => (
  <QueryClientProvider client={queryClient}>
    <TooltipProvider>
      <Toaster />
      <Sonner />

      <BrowserRouter>
        <ScrollToTop />
        <AdmissionsWelcomeModal />

        {/* Navbar ثابتة فكل الصفحات */}
        <Navbar />

        <Routes>
          <Route path="/" element={<Index />} />
          <Route path="/etablissement" element={<Etablissement />} />
          <Route path="/activites" element={<Activites />} />
          <Route path="/evenements" element={<Evenements />} />
          <Route path="/infos-pratiques" element={<InfosPratiques />} />
          <Route path="/contact" element={<Contact />} />
          <Route path="*" element={<NotFound />} />
        </Routes>

        
      </BrowserRouter>
    </TooltipProvider>
  </QueryClientProvider>
);

export default App;
