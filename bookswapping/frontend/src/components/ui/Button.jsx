import Spinner from './Spinner.jsx';

const VARIANTS = {
  primary: 'bg-primary text-white hover:bg-primary-dark disabled:bg-slate-200 disabled:text-slate-500',
  secondary: 'bg-white text-slate-900 border border-slate-300 hover:bg-slate-50 disabled:text-slate-400',
  danger: 'bg-white text-danger border border-danger hover:bg-red-50 disabled:opacity-50',
  ghost: 'text-primary hover:bg-primary-light disabled:opacity-50',
};
const SIZES = { sm: 'px-3 py-1.5 text-sm', md: 'px-4 py-2.5 text-base', lg: 'px-5 py-3 text-base' };

/** Tombol seragam: satu varian primer per area, teks berupa kata kerja (Ajukan, Simpan). */
export default function Button({
  variant = 'primary', size = 'md', loading = false, fullWidth = false, type = 'button',
  className = '', disabled = false, children, ...rest
}) {
  return (
    <button
      type={type}
      disabled={disabled || loading}
      className={`inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg font-semibold ${VARIANTS[variant]} ${SIZES[size]} ${fullWidth ? 'w-full' : ''} disabled:cursor-not-allowed ${className}`}
      {...rest}
    >
      {loading && <Spinner />}
      {children}
    </button>
  );
}
