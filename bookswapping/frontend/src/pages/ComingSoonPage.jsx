import { Link } from 'react-router-dom';
import EmptyState from '../components/ui/EmptyState.jsx';
import Button from '../components/ui/Button.jsx';

/** Halaman sementara untuk rute yang dikerjakan pada minggu berikutnya (agar menu tidak menuju halaman 404). */
export default function ComingSoonPage({ title = 'Segera hadir', week = '' }) {
  return (
    <div className="mx-auto max-w-lg py-10">
      <EmptyState
        title={title}
        description={week ? `Halaman ini dikerjakan pada ${week}.` : 'Halaman ini sedang dikerjakan.'}
        action={<Link to="/"><Button>Kembali ke Beranda</Button></Link>}
      />
    </div>
  );
}
