/*
Template Name: Fabkin - Admin & Dashboard Template
Author: Pixeleyez
Website: https://pixeleyez.com/
Contact: pixeleyez@gmail.com
File: Editor Js File
*/

document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("snowEditor")) {
        const snowEditor = new Quill("#snowEditor", {
            theme: "snow",
            modules: {
                toolbar: true,
            },
            placeholder: "Compose your content here...",
        });
    }

    let bubbleEditor = null;
    if (document.getElementById("bubbleEditor")) {
        bubbleEditor = new Quill("#bubbleEditor", {
            theme: "bubble",
            placeholder: "Silahkan ketik...",
        });
    }

    // Kantor
    const formKantor = document.getElementById("formTaskKantor");
    const formLapangan = document.getElementById("formTaskLapangan");
    const form = document.getElementById("formTask");

    if (formKantor && bubbleEditor) {
        formKantor.addEventListener("submit", function () {
            document.getElementById("keterangan").value =
                bubbleEditor.root.innerHTML;
        });
    } else if (formLapangan && bubbleEditor) {
        formLapangan.addEventListener("submit", function () {
            document.getElementById("keterangan").value =
                bubbleEditor.root.innerHTML;

            console.log(bubbleEditor.root.innerHTML);
        });
    } else if (form && bubbleEditor) {
        form.addEventListener("submit", function () {
            document.getElementById("keterangan").value =
                bubbleEditor.root.innerHTML;
        });
    }
    // End Kantor

    if (document.getElementById("eset")) {
        const eset = new Quill("#eset", {
            theme: "bubble",
            placeholder: "Buat",
        });
    }
});
