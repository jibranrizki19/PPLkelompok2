import { Routes, Route } from 'react-router-dom';
import PublicLayout from './components/layout/PublicLayout.jsx';
import AdminLayout from './components/layout/AdminLayout.jsx';
import ProtectedRoute from './components/layout/ProtectedRoute.jsx';
import HomePage from './pages/HomePage.jsx';
import RegisterPage from './pages/RegisterPage.jsx';
import VerifyOtpPage from './pages/VerifyOtpPage.jsx';
import LoginPage from './pages/LoginPage.jsx';
import ForgotPasswordPage from './pages/ForgotPasswordPage.jsx';
import ResetPasswordPage from './pages/ResetPasswordPage.jsx';
import AdminHomePage from './pages/AdminHomePage.jsx';
import NotFoundPage from './pages/NotFoundPage.jsx';
import ComingSoonPage from './pages/ComingSoonPage.jsx';

/**
 * Peta rute mengikuti sitemap (dokumen UI/UX Gambar 3.1). Rute bertanda TODO dikerjakan pada minggu yang tertera.
 */
export default function App() {
  return (
    <Routes>
      <Route element={<PublicLayout />}>
        <Route index element={<HomePage />} />                                   {/* UI-01 (katalog penuh: Minggu 3) */}
        <Route path="daftar" element={<RegisterPage />} />                       {/* UI-02 */}
        <Route path="verifikasi-email" element={<VerifyOtpPage />} />            {/* UI-03 */}
        <Route path="masuk" element={<LoginPage />} />                           {/* UI-04 */}
        <Route path="lupa-kata-sandi" element={<ForgotPasswordPage />} />        {/* UI-04 (panel atur ulang) */}
        <Route path="atur-ulang-kata-sandi" element={<ResetPasswordPage />} />   {/* UI-04 */}
        {/* Halaman sementara; ganti dengan halaman sungguhan pada minggu yang tertera */}
        <Route path="profil" element={<ProtectedRoute role="mahasiswa"><ComingSoonPage title="Profil" week="Minggu 2" /></ProtectedRoute>} />                 {/* UI-05, 05A */}
        <Route path="lemari-buku" element={<ProtectedRoute role="mahasiswa"><ComingSoonPage title="Lemari Buku" week="Minggu 2" /></ProtectedRoute>} />  {/* UI-06, 06A */}
        <Route path="wishlist" element={<ProtectedRoute role="mahasiswa"><ComingSoonPage title="Wishlist" week="Minggu 3" /></ProtectedRoute>} />        {/* UI-08 */}
        <Route path="transaksi" element={<ProtectedRoute role="mahasiswa"><ComingSoonPage title="Transaksi" week="Minggu 4" /></ProtectedRoute>} />     {/* UI-10, 10A */}
        <Route path="*" element={<NotFoundPage />} />
      </Route>

      <Route path="admin" element={<ProtectedRoute role="admin"><AdminLayout /></ProtectedRoute>}>
        <Route index element={<AdminHomePage />} />                              {/* UI-11 (isi: Minggu 6) */}
        {/* TODO Minggu 6: verifikasi-ktm, moderasi, meeting-point, user          (UI-12 s.d. UI-15) */}
        <Route path="*" element={<NotFoundPage />} />
      </Route>
    </Routes>
  );
}
