import { Navigate, useLocation } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext.jsx';
import Spinner from '../ui/Spinner.jsx';
import EmptyState from '../ui/EmptyState.jsx';
import Button from '../ui/Button.jsx';
import { Link } from 'react-router-dom';

/**
 * Melindungi halaman berdasarkan login dan peran.
 *   <ProtectedRoute role="admin"><...></ProtectedRoute>
 * Belum login -> ke /masuk (kembali ke halaman asal setelah login). Salah peran -> halaman "Akses ditolak".
 */
export default function ProtectedRoute({ role, children }) {
  const { user, loading } = useAuth();
  const location = useLocation();

  if (loading) return <div className="flex justify-center py-20 text-primary"><Spinner className="h-8 w-8" /></div>;
  if (!user) return <Navigate to="/masuk" replace state={{ from: location.pathname }} />;
  if (role && user.peran !== role) {
    return (
      <div className="mx-auto max-w-lg py-16">
        <EmptyState title="Akses ditolak" description="Anda tidak memiliki akses ke halaman ini." action={<Link to="/"><Button>Kembali ke Beranda</Button></Link>} />
      </div>
    );
  }
  return children;
}
