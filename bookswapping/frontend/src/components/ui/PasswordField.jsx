import { useState } from 'react';
import FormField from './FormField.jsx';

export default function PasswordField(props) {
  const [show, setShow] = useState(false);
  return (
    <FormField
      {...props}
      type={show ? 'text' : 'password'}
      right={(
        <button type="button" onClick={() => setShow((s) => !s)} className="rounded px-2 py-1 text-sm font-semibold text-primary" aria-pressed={show}>
          {show ? 'Sembunyikan' : 'Tampilkan'}
        </button>
      )}
    />
  );
}
