/*
Template Name: Fabkin - Admin & Dashboard Template
Author: Pixeleyez
Website: https://pixeleyez.com/
Contact: pixeleyez@gmail.com
File: Profile Setting init js
*/

document.addEventListener('DOMContentLoaded', function () {
    let genderChoice = document.getElementById('gender-choice');
    if (genderChoice) {
        const choices = new Choices('#gender-choice', {
            placeholderValue: 'Select Gender',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
        });
    }
    let stateChoice = document.getElementById('state-choice');
    if (stateChoice) {
        const choices = new Choices('#state-choice', {
            placeholderValue: 'Select State',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
        });
    }

    let statusChoice = document.getElementById('status-choice');
    if (statusChoice) {
        const choices = new Choices('#status-choice', {
            placeholderValue: 'Select',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
            shouldSort: false
        });
    }

    let lokasi = document.getElementById('lokasi');
    if (lokasi) {
        const choices = new Choices('#lokasi', {
            placeholderValue: 'Silahkan Pilih',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
            shouldSort: false
        });
    }

    let pendidikanMinimal = document.getElementById('pendidikan-minimal');
    if (pendidikanMinimal) {
        const choices = new Choices('#pendidikan-minimal', {
            placeholderValue: 'Silahkan Pilih',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
            shouldSort: false
        });
    }

    let jenisPekerjaan = document.getElementById('jenis_pekerjaan');
    if (jenisPekerjaan) {
        const choices = new Choices('#jenis_pekerjaan', {
            placeholderValue: 'Silahkan Pilih',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
            shouldSort: false
        });
    }

    let experienceLevel = document.getElementById('experience_level');
    if (experienceLevel) {
        const choices = new Choices('#experience_level', {
            placeholderValue: 'Silahkan Pilih',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
            shouldSort: false
        });
    }

    let filerLokasi = document.getElementsByClassName('filer-lokasi');
    if (filerLokasi) {
        for (let i = 0; i < filerLokasi.length; i++) {
            const choices = new Choices(filerLokasi[i], {
                placeholderValue: 'Silahkan Pilih',
                searchPlaceholderValue: 'Search...',
                removeItemButton: true,
                itemSelectText: 'Press to select',
                shouldSort: false
            });
        }
    }
    let receiverChoice = document.getElementsByClassName("receiver-id");
    if (receiverChoice) {
        const choices = new Choices(".receiver-id", {
            placeholderValue: "Pilih Penerima SPK",
            searchPlaceholderValue: "Search...",
            removeItemButton: true,
            itemSelectText: "Press to select",
        });
    }
});