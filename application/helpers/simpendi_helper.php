<?php
defined('BASEPATH') or exit('No direct script access allowed');

function tanggal()
    {
        $tanggal = '';
        date_default_timezone_set('Asia/Jakarta');
        switch (date('M')){
            case 'Jan':
                $tanggal = date('d').' Januari '.date('Y');
                break;
            case 'Feb':
                $tanggal = date('d').' Februari '.date('Y');
                break;
            case 'Mar':
                $tanggal = date('d').' Maret '.date('Y');
                break;
            case 'Apr':
                $tanggal = date('d').' April '.date('Y');
                break;
            case 'May':
                $tanggal = date('d').' Mei '.date('Y');
                break;
            case 'Jun':
                $tanggal = date('d').' Juni '.date('Y');
                break;
            case 'Jul':
                $tanggal = date('d').' Juli '.date('Y');
                break;
            case 'Aug':
                $tanggal = date('d').' Agustus '.date('Y');
                break;
            case 'Sep':
                $tanggal = date('d').' September '.date('Y');
                break;
            case 'Oct':
                $tanggal = date('d').' Oktober '.date('Y');
                break;
            case 'Nov':
                $tanggal = date('d').' November '.date('Y');
                break;
            case 'Dec':
                $tanggal = date('d').' Desember '.date('Y');
                break;
            default:
                $tanggal = date('M Y');
                break;
        }
        return $tanggal;
    }