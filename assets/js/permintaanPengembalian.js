const keyword = document.getElementById('keyword');
const list = document.getElementById('list');

keyword.addEventListener('keyup', function () {

    const xhr = new XMLHttpRequest();

    // cek ajax
    xhr.onreadystatechange = function () {
        if (xhr.status == 200 && xhr.readyState == 4) {
            list.innerHTML = xhr.responseText;
        }
    }

    xhr.open('GET', '../ajax/searchPermintaanKembaliBuku.php?keyword=' + keyword.value, true);
    xhr.send();

})