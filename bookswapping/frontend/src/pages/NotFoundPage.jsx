import { Link } from 'react-router-dom';
import EmptyState from '../components/ui/EmptyState.jsx';
import Button from '../components/ui/Button.jsx';

export default function NotFoundPage() {
  return (
    <div className="mx-auto max-w-lg py-10">
      <EmptyState title="Halaman tidak ditemukan" description="Alamat yang Anda buka tidak ada atau sudah dipindahkan." action={<Link to="/"><Button>Kembali ke Beranda</Button></Link>} />
    </div>
  );
}
