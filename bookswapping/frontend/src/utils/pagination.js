/** Daftar nomor halaman yang ditampilkan: 1 ... (tetangga) ... terakhir. */
export function pageList(page, totalPages) {
  const set = new Set([1, totalPages, page - 1, page, page + 1]);
  const nums = [...set].filter((n) => n >= 1 && n <= totalPages).sort((a, b) => a - b);
  const out = [];
  nums.forEach((n, i) => {
    if (i > 0 && n - nums[i - 1] > 1) out.push('...');
    out.push(n);
  });
  return out;
}
