export function showSuccess(msg = 'Data berhasil disimpan!') {
  Swal.fire({
    title: 'Berhasil! :>',
    text: msg,
    icon: 'success',
    confirmButtonText: 'Oke'
  });
}

export function showError(msg = 'Terjadi kesalahan!') {
  Swal.fire({
    title: 'Gagal! :<',
    text: msg,
    icon: 'error',
    confirmButtonText: 'Oke'
  });
}

export function confirmDelete (msg = 'Yakin ingin hapus?') {
  Swal.fire({
  title: "Apakah kamu yakin?",
  text: msg,
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Ya, lakukan!"
}).then((result) => {
  if (result.isConfirmed) {
    const link = window.currentDeleteLink;

    if (link) {
      window.location.href = link.href;
    }
  }
});
}
window.confirmDelete = (message, el) => {
    window.currentDeleteLink = el; // simpan link
    confirmDelete(message);
};


export function confirmChange (msg = 'Yakin ingin ubah?') {
  Swal.fire({
  title: "Apakah kamu yakin?",
  text: msg,
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Ya, ubah data ini!"
}).then((result) => {
  if (result.isConfirmed) {
    const link = window.currentDeleteLink;

    if (link) {
      window.location.href = link.href;
    }
  }
});
}
window.confirmChange = (message, el) => {
    window.currentDeleteLink = el; // simpan link
    confirmChange(message);
};


