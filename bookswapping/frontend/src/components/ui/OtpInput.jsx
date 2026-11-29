import { useRef } from 'react';

/**
 * Enam kotak OTP: ketik memindahkan fokus, Backspace mundur, dan tempel kode (paste) didukung.
 * onChange(string) dipanggil setiap perubahan; onComplete(string) saat enam digit terisi.
 */
export default function OtpInput({ length = 6, value = '', onChange, onComplete, disabled = false, error = false }) {
  const refs = useRef([]);
  const digits = Array.from({ length }, (_, i) => value[i] || '');

  const update = (next) => {
    onChange?.(next);
    if (next.length === length) onComplete?.(next);
  };

  const handleChange = (i, e) => {
    const d = e.target.value.replace(/\D/g, '');
    if (!d) return;
    const next = (value.slice(0, i) + d + value.slice(i + 1)).slice(0, length);
    update(next);
    refs.current[Math.min(i + d.length, length - 1)]?.focus();
  };

  const handleKeyDown = (i, e) => {
    if (e.key === 'Backspace') {
      e.preventDefault();
      if (value[i]) update(value.slice(0, i) + value.slice(i + 1));
      else if (i > 0) { update(value.slice(0, i - 1) + value.slice(i)); refs.current[i - 1]?.focus(); }
    } else if (e.key === 'ArrowLeft' && i > 0) refs.current[i - 1]?.focus();
    else if (e.key === 'ArrowRight' && i < length - 1) refs.current[i + 1]?.focus();
  };

  const handlePaste = (e) => {
    const pasted = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, length);
    if (!pasted) return;
    e.preventDefault();
    update(pasted);
    refs.current[Math.min(pasted.length, length - 1)]?.focus();
  };

  return (
    <div className="flex justify-center gap-2" role="group" aria-label="Kode verifikasi 6 digit">
      {digits.map((d, i) => (
        <input
          key={i}
          ref={(el) => { refs.current[i] = el; }}
          value={d}
          onChange={(e) => handleChange(i, e)}
          onKeyDown={(e) => handleKeyDown(i, e)}
          onPaste={handlePaste}
          disabled={disabled}
          inputMode="numeric"
          autoComplete={i === 0 ? 'one-time-code' : 'off'}
          maxLength={1}
          aria-label={`Digit ${i + 1}`}
          aria-invalid={error ? 'true' : 'false'}
          className={`h-12 w-11 rounded-lg border bg-white text-center text-xl font-semibold ${error ? 'border-danger' : 'border-slate-300'} disabled:bg-slate-100`}
        />
      ))}
    </div>
  );
}
