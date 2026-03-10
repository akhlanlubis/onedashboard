/*
Template Name: Fabkin - Admin & Dashboard Template
Author: Pixeleyez
Website: https://pixeleyez.com/
Contact: pixeleyez@gmail.com
File: DataTable init js
*/
"use strict";

// Default DataTable configuration for Bootstrap 5
var defaults = {
    language: {
        info: "Showing _START_ to _END_ of _TOTAL_ records",
        infoEmpty: "Showing no records",
        lengthMenu: "_MENU_",
        paginate: {
            first: '<i class="ri-arrow-left-double-line"></i>',
            last: '<i class="ri-arrow-right-double-line"></i>',
            next: '<i class="ri-arrow-right-s-line"></i>',
            previous: '<i class="ri-arrow-left-s-line"></i>',
        },
    },
};

// Extend jQuery DataTable defaults
$.extend(true, $.fn.dataTable.defaults, defaults);

// DataTable initialization
(function (factory) {
    if (typeof define === "function" && define.amd) {
        define(["jquery", "datatables.net"], factory);
    } else {
        factory(jQuery);
    }
})(function ($) {
    var DataTable = $.fn.dataTable;

    // Set DataTable defaults
    $.extend(true, DataTable.defaults, {
        pagingType: "simple_numbers",
        // dom: "<'table-responsive'tr><'d-flex gap-3 justify-content-center justify-content-md-between flex-wrap'l p>",
        dom: "<'d-flex justify-content-between align-items-center mb-3'f l><'table-responsive'tr><'d-flex gap-3 justify-content-center justify-content-md-between flex-wrap'p>",
        renderer: "bootstrap",
    });

    // Default classes for Bootstrap 5
    $.extend(DataTable.ext.classes, {
        sWrapper: "dataTables_wrapper dt-bootstrap5",
        sFilterInput: "form-control",
        sLengthSelect: "form-select",
        sPageButton: "paginate_button page-item",
    });

    return DataTable;
});

// Add Bootstrap classes to filter input
$(document).on("init.dt", function (e, settings) {
    $(settings.nTableWrapper)
        .find(".dt-buttons button.dt-button")
        .addClass("btn btn-primary"); // Style input
    $(settings.nTableWrapper)
        .find(".dataTables_filter input")
        .addClass("form-control");
});

// ------------------------------------------------

$(document).ready(function () {
    $("#default_datatable").DataTable();
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#scroll-vertical", {
        scrollY: "210px",
        scrollCollapse: true,
        paging: false,
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#scroll-horizontal", {
        scrollX: true,
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#alternative-pagination", {
        pagingType: "full_numbers",
        searching: true,
        responsive: true,
        paging: true,
        lengthChange: true,
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#alternative-pagination_task", {
        pagingType: "full_numbers",
        searching: true,
        responsive: true,
        paging: true,
        lengthChange: true,
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable(".alternative-pagination_task", {
        pagingType: "full_numbers",
        searching: true,
        responsive: true,
        paging: true,
        lengthChange: true,
        lengthMenu: [10, 25, 50, 100], // Pilihan jumlah data per halaman
        pageLength: 10, // Default jumlah data per halaman
        order: [], // No default sorting
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Berikutnya",
                previous: "Sebelumnya",
            },
        },
        dom: "lftip", // Layout control
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#alternative-pagination_task_count", {
        pagingType: "full_numbers",
        searching: true,
        responsive: true,
        paging: true,
        lengthChange: true,
    });
});

//buttons exmples
document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#buttons-datatables", {
        dom: "Bfrtip",
        // buttons: [
        //     'copy', 'csv', 'excel', 'print', 'pdf'
        // ]
        buttons: ["excel", "print"],
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#table2", {
        dom: "Bfrtip",
        buttons: ["excel", "print"],
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable("#table3", {
        dom: "Bfrtip",
        buttons: ["excel", "print"],
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let table = new DataTable(".pagination-table", {
        pagingType: "full_numbers",
        searching: true,
        responsive: true,
        paging: true,
        lengthChange: true,
        lengthMenu: [10, 25, 50, 100],
        dom: "Bfrtip",
        buttons: ["excel", "print"],

        // buttons: [
        //     {
        //         extend: "excel",
        //         exportOptions: {
        //             columns: ":not(.no-export)",
        //         },
        //     },
        //     {
        //         extend: "print",
        //         exportOptions: {
        //             columns: ":not(.no-export)",
        //         },
        //     },
        //     {
        //         extend: "pdf",
        //         exportOptions: {
        //             columns: ":not(.no-export)",
        //         },
        //         customize: function (doc) {
        //             doc.defaultStyle.fontSize = 10;
        //             doc.styles.tableHeader.alignment = "center";
        //         },
        //     },
        // ],
    });
});

// B → Buttons
// f → filter (search)
// r → processing
// t → table
// i → info
// p → pagination

// document.addEventListener("DOMContentLoaded", function () {
//     let table = new DataTable(".buttons-datatables", {
//         ordering: false,
//         dom: "Bfrtip",
//         columnDefs: [
//             {
//                 targets: "_all", // Atau tentukan range kolom, misal: [2, 3, 4]
//                 orderable: false,
//             },
//         ],
//         buttons: [
//             {
//                 extend: "excelHtml5",
//                 text: "Export Excel",
//                 filename: "WLA-" + namaUser + "-" + bulan + "-" + jabatanUser,
//                 title: null, // matikan title default
//                 customize: function (xlsx) {
//                     var sheet = xlsx.xl.worksheets["sheet1.xml"];
//                     var rows = $("row", sheet);

//                     // Geser semua row ke bawah 5 baris
//                     rows.each(function () {
//                         var rowIndex = parseInt($(this).attr("r"));
//                         $(this).attr("r", rowIndex + 5);
//                     });

//                     $("row c", sheet).each(function () {
//                         var cellRef = $(this).attr("r");
//                         var column = cellRef.replace(/[0-9]/g, "");
//                         var row = parseInt(cellRef.replace(/[A-Z]/g, "")) + 5;
//                         $(this).attr("r", column + row);
//                     });

//                     var header =
//                         '<row r="1"><c t="inlineStr" r="A1"><is><t>Nama: ' + namaUser + "</t></is></c></row>" +
//                         '<row r="2"><c t="inlineStr" r="A2"><is><t>NIK: ' + nikUser + "</t></is></c></row>" +
//                         '<row r="3"><c t="inlineStr" r="A3"><is><t>Jabatan: ' + jabatanUser + "</t></is></c></row>" +
//                         '<row r="4"><c t="inlineStr" r="A4"><is><t>Bulan: ' + bulan + "</t></is></c></row>" +
//                         '<row r="5"></row>';

//                     sheet.childNodes[0].childNodes[1].innerHTML =
//                         header + sheet.childNodes[0].childNodes[1].innerHTML;
//                 },
//                 // customize: function (xlsx) {
//                 //     var sheet = xlsx.xl.worksheets["sheet1.xml"];
//                 //     var styles = xlsx.xl["styles.xml"];

//                 //     // =========================
//                 //     // TAMBAH BORDER STYLE
//                 //     // =========================

//                 //     var borders = $("borders", styles);
//                 //     borders.append(`
//                 //         <border>
//                 //             <left style="thin"><color auto="1"/></left>
//                 //             <right style="thin"><color auto="1"/></right>
//                 //             <top style="thin"><color auto="1"/></top>
//                 //             <bottom style="thin"><color auto="1"/></bottom>
//                 //             <diagonal/>
//                 //         </border>
//                 //     `);

//                 //     var borderCount = $("borders border", styles).length - 1;

//                 //     var cellXfs = $("cellXfs", styles);
//                 //     cellXfs.append(`
//                 //         <xf numFmtId="0" fontId="0" fillId="0" borderId="${borderCount}" xfId="0" applyBorder="1"/>
//                 //     `);

//                 //     var styleIndex = $("cellXfs xf", styles).length - 1;

//                 //     // =========================
//                 //     // GESER HEADER KE BAWAH 5 BARIS
//                 //     // =========================

//                 //     var rows = $("row", sheet);

//                 //     rows.each(function () {
//                 //         var rowIndex = parseInt($(this).attr("r"));
//                 //         $(this).attr("r", rowIndex + 5);
//                 //     });

//                 //     $("row c", sheet).each(function () {
//                 //         var cellRef = $(this).attr("r");
//                 //         var column = cellRef.replace(/[0-9]/g, "");
//                 //         var row = parseInt(cellRef.replace(/[A-Z]/g, "")) + 5;
//                 //         $(this).attr("r", column + row);
//                 //     });

//                 //     // =========================
//                 //     // HEADER CUSTOM
//                 //     // =========================

//                 //     var header =
//                 //         '<row r="1"><c t="inlineStr" r="A1"><is><t>Nama: ' +
//                 //         namaUser +
//                 //         "</t></is></c></row>" +
//                 //         '<row r="2"><c t="inlineStr" r="A2"><is><t>NIK: ' +
//                 //         nikUser +
//                 //         "</t></is></c></row>" +
//                 //         '<row r="3"><c t="inlineStr" r="A3"><is><t>Jabatan: ' +
//                 //         jabatanUser +
//                 //         "</t></is></c></row>" +
//                 //         '<row r="4"><c t="inlineStr" r="A4"><is><t>Bulan: ' +
//                 //         bulan +
//                 //         "</t></is></c></row>" +
//                 //         '<row r="5"></row>';

//                 //     sheet.childNodes[0].childNodes[1].innerHTML =
//                 //         header + sheet.childNodes[0].childNodes[1].innerHTML;

//                 //     // =========================
//                 //     // TERAPKAN BORDER KE SEMUA CELL TABEL
//                 //     // =========================

//                 //     $("row", sheet).each(function () {
//                 //         var rowNum = parseInt($(this).attr("r"));

//                 //         if (rowNum > 5) {
//                 //             // setelah header custom
//                 //             $(this).find("c").attr("s", styleIndex);
//                 //         }
//                 //     });
//                 // },
//             },
//             "print",
//         ],
//     });
// });

document.addEventListener("DOMContentLoaded", function () {
    function cleanXml(str) {
        if (!str) return "";

        return str
            .normalize("NFKD")
            .replace(/[\x00-\x08\x0B\x0C\x0E-\x1F]/g, "")
            .replace(/\u00A0/g, " ") // non-breaking space
            .replace(/\u200B/g, "") // zero width space
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&apos;");
    }

    let table = new DataTable(".buttons-datatables", {
        ordering: false,
        dom: "Bfrtip",
        columnDefs: [
            {
                targets: "_all",
                orderable: false,
            },
        ],
        buttons: [
            {
                extend: "excelHtml5",
                text: "Export Excel",
                filename: "WLA-" + namaUser + "-" + bulan + "-" + jabatanUser,
                title: null,
                customize: function (xlsx) {
                    var sheet = xlsx.xl.worksheets["sheet1.xml"];
                    var rows = $("row", sheet);

                    rows.each(function () {
                        var rowIndex = parseInt($(this).attr("r"));
                        $(this).attr("r", rowIndex + 5);
                    });

                    $("row c", sheet).each(function () {
                        var cellRef = $(this).attr("r");
                        var column = cellRef.replace(/[0-9]/g, "");
                        var row = parseInt(cellRef.replace(/[A-Z]/g, "")) + 5;
                        $(this).attr("r", column + row);
                    });

                    var header =
                        '<row r="1"><c t="inlineStr" r="A1"><is><t>Nama: ' +
                        cleanXml(namaUser) +
                        "</t></is></c></row>" +
                        '<row r="2"><c t="inlineStr" r="A2"><is><t>NIK: ' +
                        cleanXml(nikUser) +
                        "</t></is></c></row>" +
                        '<row r="3"><c t="inlineStr" r="A3"><is><t>Jabatan: ' +
                        cleanXml(jabatanUser) +
                        "</t></is></c></row>" +
                        '<row r="4"><c t="inlineStr" r="A4"><is><t>Bulan: ' +
                        cleanXml(bulan) +
                        "</t></is></c></row>" +
                        '<row r="5"></row>';

                    sheet.childNodes[0].childNodes[1].innerHTML =
                        header + sheet.childNodes[0].childNodes[1].innerHTML;
                },
            },
            "print",
        ],
    });
});

// document.addEventListener("DOMContentLoaded", function () {
//     let table = new DataTable(".pagination-table3", {
//         pagingType: "full_numbers",
//         searching: true,
//         responsive: true,
//         paging: true,
//         lengthChange: true,
//         lengthMenu: [10, 25, 50, 100],
//         dom: "Bfrtip",
//         buttons: [],
//     });
// });

document.addEventListener("DOMContentLoaded", function () {
                let table = new DataTable(".pagination-table3", {
                    pagingType: "full_numbers",
                    searching: true,
                    responsive: true,
                    paging: true,
                    lengthChange: true,
                    lengthMenu: [10, 25, 50, 100],
                    dom: "Bfrtip",
                    buttons: [
                        {
                            extend: "excelHtml5",
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4]
                            },
                            customize: function (xlsx) {
                                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                                $('row c', sheet).attr('s', '25');
                                $('row:eq(1) c', sheet).each(function () {
                                    $(this).attr('s', '40');
                                });
                            }
                        }
                    ],
                });
            });