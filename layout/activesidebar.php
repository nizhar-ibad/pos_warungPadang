<?php 
function active_sidebar(string $pagename): string
{
    $current = basename(dirname($_SERVER['PHP_SELF'])); // ambil nama folder
    $active   = 'flex items-center space-x-3 px-3 py-2.5 bg-yellow-500 text-on-primary rounded-lg transition-transform active:scale-95 text-slate-200 font-medium text-sm';
    $inactive = 'flex items-center space-x-3 px-3 py-2.5 text-slate-300 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-transform active:scale-95 font-medium text-sm';
    return ($current === $pagename) ? $active : $inactive;
}