<!-- Content Wrapper. Contains page content -->
<style>
    /* Styles go here */
    #middle {
        position: absolute;
        top: 260px;
    }

    /*!
     * Datepicker for Bootstrap v1.5.0-dev (https://github.com/eternicode/bootstrap-datepicker)
     *
     * Copyright 2012 Stefan Petre
     * Improvements by Andrew Rowls
     * Licensed under the Apache License v2.0 (http://www.apache.org/licenses/LICENSE-2.0)
     */
    .datepicker {
        border-radius: 4px;
        direction: ltr
    }

    .datepicker-inline {
        width: 220px
    }

    .datepicker.datepicker-rtl {
        direction: rtl
    }

    .datepicker.datepicker-rtl table tr td span {
        float: right
    }

    .datepicker-dropdown {
        top: 0;
        left: 0;
        padding: 4px
    }

    .datepicker-dropdown:before {
        content: '';
        display: inline-block;
        border-left: 7px solid transparent;
        border-right: 7px solid transparent;
        border-bottom: 7px solid #ccc;
        border-top: 0;
        border-bottom-color: rgba(0, 0, 0, .2);
        position: absolute
    }

    .datepicker-dropdown:after {
        content: '';
        display: inline-block;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-bottom: 6px solid #fff;
        border-top: 0;
        position: absolute
    }

    .datepicker-dropdown.datepicker-orient-left:before {
        left: 6px
    }

    .datepicker-dropdown.datepicker-orient-left:after {
        left: 7px
    }

    .datepicker-dropdown.datepicker-orient-right:before {
        right: 6px
    }

    .datepicker-dropdown.datepicker-orient-right:after {
        right: 7px
    }

    .datepicker-dropdown.datepicker-orient-bottom:before {
        top: -7px
    }

    .datepicker-dropdown.datepicker-orient-bottom:after {
        top: -6px
    }

    .datepicker-dropdown.datepicker-orient-top:before {
        bottom: -7px;
        border-bottom: 0;
        border-top: 7px solid #999
    }

    .datepicker-dropdown.datepicker-orient-top:after {
        bottom: -6px;
        border-bottom: 0;
        border-top: 6px solid #fff
    }

    .datepicker > div {
        display: none
    }

    .datepicker.days .datepicker-days, .datepicker.months .datepicker-months, .datepicker.years .datepicker-years {
        display: block
    }

    .datepicker table {
        margin: 0;
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -khtml-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none
    }

    .datepicker table tr td, .datepicker table tr th {
        text-align: center;
        width: 30px;
        height: 30px;
        border-radius: 4px;
        border: none
    }

    .table-striped .datepicker table tr td, .table-striped .datepicker table tr th {
        background-color: transparent
    }

    .datepicker table tr td.day:hover, .datepicker table tr td.day.focused {
        background: #eee;
        cursor: pointer
    }

    .datepicker table tr td.old, .datepicker table tr td.new {
        color: #999
    }

    .datepicker table tr td.disabled, .datepicker table tr td.disabled:hover {
        background: 0 0;
        color: #999;
        cursor: default
    }

    .datepicker table tr td.highlighted {
        background: #d9edf7;
        border-radius: 0
    }

    .datepicker table tr td.today, .datepicker table tr td.today:hover, .datepicker table tr td.today.disabled, .datepicker table tr td.today.disabled:hover {
        color: #000;
        background-color: #ffdb99;
        border-color: #ffb733
    }

    .datepicker table tr td.today:hover, .datepicker table tr td.today:hover:hover, .datepicker table tr td.today.disabled:hover, .datepicker table tr td.today.disabled:hover:hover, .datepicker table tr td.today:focus, .datepicker table tr td.today:hover:focus, .datepicker table tr td.today.disabled:focus, .datepicker table tr td.today.disabled:hover:focus, .datepicker table tr td.today:active, .datepicker table tr td.today:hover:active, .datepicker table tr td.today.disabled:active, .datepicker table tr td.today.disabled:hover:active, .datepicker table tr td.today.active, .datepicker table tr td.today:hover.active, .datepicker table tr td.today.disabled.active, .datepicker table tr td.today.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.today, .open .dropdown-toggle.datepicker table tr td.today:hover, .open .dropdown-toggle.datepicker table tr td.today.disabled, .open .dropdown-toggle.datepicker table tr td.today.disabled:hover {
        color: #000;
        background-color: #ffcd70;
        border-color: #f59e00
    }

    .datepicker table tr td.today:active, .datepicker table tr td.today:hover:active, .datepicker table tr td.today.disabled:active, .datepicker table tr td.today.disabled:hover:active, .datepicker table tr td.today.active, .datepicker table tr td.today:hover.active, .datepicker table tr td.today.disabled.active, .datepicker table tr td.today.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.today, .open .dropdown-toggle.datepicker table tr td.today:hover, .open .dropdown-toggle.datepicker table tr td.today.disabled, .open .dropdown-toggle.datepicker table tr td.today.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.today.disabled, .datepicker table tr td.today:hover.disabled, .datepicker table tr td.today.disabled.disabled, .datepicker table tr td.today.disabled:hover.disabled, .datepicker table tr td.today[disabled], .datepicker table tr td.today:hover[disabled], .datepicker table tr td.today.disabled[disabled], .datepicker table tr td.today.disabled:hover[disabled], fieldset[disabled] .datepicker table tr td.today, fieldset[disabled] .datepicker table tr td.today:hover, fieldset[disabled] .datepicker table tr td.today.disabled, fieldset[disabled] .datepicker table tr td.today.disabled:hover, .datepicker table tr td.today.disabled:hover, .datepicker table tr td.today:hover.disabled:hover, .datepicker table tr td.today.disabled.disabled:hover, .datepicker table tr td.today.disabled:hover.disabled:hover, .datepicker table tr td.today[disabled]:hover, .datepicker table tr td.today:hover[disabled]:hover, .datepicker table tr td.today.disabled[disabled]:hover, .datepicker table tr td.today.disabled:hover[disabled]:hover, fieldset[disabled] .datepicker table tr td.today:hover, fieldset[disabled] .datepicker table tr td.today:hover:hover, fieldset[disabled] .datepicker table tr td.today.disabled:hover, fieldset[disabled] .datepicker table tr td.today.disabled:hover:hover, .datepicker table tr td.today.disabled:focus, .datepicker table tr td.today:hover.disabled:focus, .datepicker table tr td.today.disabled.disabled:focus, .datepicker table tr td.today.disabled:hover.disabled:focus, .datepicker table tr td.today[disabled]:focus, .datepicker table tr td.today:hover[disabled]:focus, .datepicker table tr td.today.disabled[disabled]:focus, .datepicker table tr td.today.disabled:hover[disabled]:focus, fieldset[disabled] .datepicker table tr td.today:focus, fieldset[disabled] .datepicker table tr td.today:hover:focus, fieldset[disabled] .datepicker table tr td.today.disabled:focus, fieldset[disabled] .datepicker table tr td.today.disabled:hover:focus, .datepicker table tr td.today.disabled:active, .datepicker table tr td.today:hover.disabled:active, .datepicker table tr td.today.disabled.disabled:active, .datepicker table tr td.today.disabled:hover.disabled:active, .datepicker table tr td.today[disabled]:active, .datepicker table tr td.today:hover[disabled]:active, .datepicker table tr td.today.disabled[disabled]:active, .datepicker table tr td.today.disabled:hover[disabled]:active, fieldset[disabled] .datepicker table tr td.today:active, fieldset[disabled] .datepicker table tr td.today:hover:active, fieldset[disabled] .datepicker table tr td.today.disabled:active, fieldset[disabled] .datepicker table tr td.today.disabled:hover:active, .datepicker table tr td.today.disabled.active, .datepicker table tr td.today:hover.disabled.active, .datepicker table tr td.today.disabled.disabled.active, .datepicker table tr td.today.disabled:hover.disabled.active, .datepicker table tr td.today[disabled].active, .datepicker table tr td.today:hover[disabled].active, .datepicker table tr td.today.disabled[disabled].active, .datepicker table tr td.today.disabled:hover[disabled].active, fieldset[disabled] .datepicker table tr td.today.active, fieldset[disabled] .datepicker table tr td.today:hover.active, fieldset[disabled] .datepicker table tr td.today.disabled.active, fieldset[disabled] .datepicker table tr td.today.disabled:hover.active {
        background-color: #ffdb99;
        border-color: #ffb733
    }

    .datepicker table tr td.today:hover:hover {
        color: #000
    }

    .datepicker table tr td.today.active:hover {
        color: #fff
    }

    .datepicker table tr td.range, .datepicker table tr td.range:hover, .datepicker table tr td.range.disabled, .datepicker table tr td.range.disabled:hover {
        background: #eee;
        border-radius: 0
    }

    .datepicker table tr td.range.today, .datepicker table tr td.range.today:hover, .datepicker table tr td.range.today.disabled, .datepicker table tr td.range.today.disabled:hover {
        color: #000;
        background-color: #f7ca77;
        border-color: #f1a417;
        border-radius: 0
    }

    .datepicker table tr td.range.today:hover, .datepicker table tr td.range.today:hover:hover, .datepicker table tr td.range.today.disabled:hover, .datepicker table tr td.range.today.disabled:hover:hover, .datepicker table tr td.range.today:focus, .datepicker table tr td.range.today:hover:focus, .datepicker table tr td.range.today.disabled:focus, .datepicker table tr td.range.today.disabled:hover:focus, .datepicker table tr td.range.today:active, .datepicker table tr td.range.today:hover:active, .datepicker table tr td.range.today.disabled:active, .datepicker table tr td.range.today.disabled:hover:active, .datepicker table tr td.range.today.active, .datepicker table tr td.range.today:hover.active, .datepicker table tr td.range.today.disabled.active, .datepicker table tr td.range.today.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.range.today, .open .dropdown-toggle.datepicker table tr td.range.today:hover, .open .dropdown-toggle.datepicker table tr td.range.today.disabled, .open .dropdown-toggle.datepicker table tr td.range.today.disabled:hover {
        color: #000;
        background-color: #f4bb51;
        border-color: #bf800c
    }

    .datepicker table tr td.range.today:active, .datepicker table tr td.range.today:hover:active, .datepicker table tr td.range.today.disabled:active, .datepicker table tr td.range.today.disabled:hover:active, .datepicker table tr td.range.today.active, .datepicker table tr td.range.today:hover.active, .datepicker table tr td.range.today.disabled.active, .datepicker table tr td.range.today.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.range.today, .open .dropdown-toggle.datepicker table tr td.range.today:hover, .open .dropdown-toggle.datepicker table tr td.range.today.disabled, .open .dropdown-toggle.datepicker table tr td.range.today.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.range.today.disabled, .datepicker table tr td.range.today:hover.disabled, .datepicker table tr td.range.today.disabled.disabled, .datepicker table tr td.range.today.disabled:hover.disabled, .datepicker table tr td.range.today[disabled], .datepicker table tr td.range.today:hover[disabled], .datepicker table tr td.range.today.disabled[disabled], .datepicker table tr td.range.today.disabled:hover[disabled], fieldset[disabled] .datepicker table tr td.range.today, fieldset[disabled] .datepicker table tr td.range.today:hover, fieldset[disabled] .datepicker table tr td.range.today.disabled, fieldset[disabled] .datepicker table tr td.range.today.disabled:hover, .datepicker table tr td.range.today.disabled:hover, .datepicker table tr td.range.today:hover.disabled:hover, .datepicker table tr td.range.today.disabled.disabled:hover, .datepicker table tr td.range.today.disabled:hover.disabled:hover, .datepicker table tr td.range.today[disabled]:hover, .datepicker table tr td.range.today:hover[disabled]:hover, .datepicker table tr td.range.today.disabled[disabled]:hover, .datepicker table tr td.range.today.disabled:hover[disabled]:hover, fieldset[disabled] .datepicker table tr td.range.today:hover, fieldset[disabled] .datepicker table tr td.range.today:hover:hover, fieldset[disabled] .datepicker table tr td.range.today.disabled:hover, fieldset[disabled] .datepicker table tr td.range.today.disabled:hover:hover, .datepicker table tr td.range.today.disabled:focus, .datepicker table tr td.range.today:hover.disabled:focus, .datepicker table tr td.range.today.disabled.disabled:focus, .datepicker table tr td.range.today.disabled:hover.disabled:focus, .datepicker table tr td.range.today[disabled]:focus, .datepicker table tr td.range.today:hover[disabled]:focus, .datepicker table tr td.range.today.disabled[disabled]:focus, .datepicker table tr td.range.today.disabled:hover[disabled]:focus, fieldset[disabled] .datepicker table tr td.range.today:focus, fieldset[disabled] .datepicker table tr td.range.today:hover:focus, fieldset[disabled] .datepicker table tr td.range.today.disabled:focus, fieldset[disabled] .datepicker table tr td.range.today.disabled:hover:focus, .datepicker table tr td.range.today.disabled:active, .datepicker table tr td.range.today:hover.disabled:active, .datepicker table tr td.range.today.disabled.disabled:active, .datepicker table tr td.range.today.disabled:hover.disabled:active, .datepicker table tr td.range.today[disabled]:active, .datepicker table tr td.range.today:hover[disabled]:active, .datepicker table tr td.range.today.disabled[disabled]:active, .datepicker table tr td.range.today.disabled:hover[disabled]:active, fieldset[disabled] .datepicker table tr td.range.today:active, fieldset[disabled] .datepicker table tr td.range.today:hover:active, fieldset[disabled] .datepicker table tr td.range.today.disabled:active, fieldset[disabled] .datepicker table tr td.range.today.disabled:hover:active, .datepicker table tr td.range.today.disabled.active, .datepicker table tr td.range.today:hover.disabled.active, .datepicker table tr td.range.today.disabled.disabled.active, .datepicker table tr td.range.today.disabled:hover.disabled.active, .datepicker table tr td.range.today[disabled].active, .datepicker table tr td.range.today:hover[disabled].active, .datepicker table tr td.range.today.disabled[disabled].active, .datepicker table tr td.range.today.disabled:hover[disabled].active, fieldset[disabled] .datepicker table tr td.range.today.active, fieldset[disabled] .datepicker table tr td.range.today:hover.active, fieldset[disabled] .datepicker table tr td.range.today.disabled.active, fieldset[disabled] .datepicker table tr td.range.today.disabled:hover.active {
        background-color: #f7ca77;
        border-color: #f1a417
    }

    .datepicker table tr td.selected, .datepicker table tr td.selected:hover, .datepicker table tr td.selected.disabled, .datepicker table tr td.selected.disabled:hover {
        color: #fff;
        background-color: #999;
        border-color: #555;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, .25)
    }

    .datepicker table tr td.selected:hover, .datepicker table tr td.selected:hover:hover, .datepicker table tr td.selected.disabled:hover, .datepicker table tr td.selected.disabled:hover:hover, .datepicker table tr td.selected:focus, .datepicker table tr td.selected:hover:focus, .datepicker table tr td.selected.disabled:focus, .datepicker table tr td.selected.disabled:hover:focus, .datepicker table tr td.selected:active, .datepicker table tr td.selected:hover:active, .datepicker table tr td.selected.disabled:active, .datepicker table tr td.selected.disabled:hover:active, .datepicker table tr td.selected.active, .datepicker table tr td.selected:hover.active, .datepicker table tr td.selected.disabled.active, .datepicker table tr td.selected.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.selected, .open .dropdown-toggle.datepicker table tr td.selected:hover, .open .dropdown-toggle.datepicker table tr td.selected.disabled, .open .dropdown-toggle.datepicker table tr td.selected.disabled:hover {
        color: #fff;
        background-color: #858585;
        border-color: #373737
    }

    .datepicker table tr td.selected:active, .datepicker table tr td.selected:hover:active, .datepicker table tr td.selected.disabled:active, .datepicker table tr td.selected.disabled:hover:active, .datepicker table tr td.selected.active, .datepicker table tr td.selected:hover.active, .datepicker table tr td.selected.disabled.active, .datepicker table tr td.selected.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.selected, .open .dropdown-toggle.datepicker table tr td.selected:hover, .open .dropdown-toggle.datepicker table tr td.selected.disabled, .open .dropdown-toggle.datepicker table tr td.selected.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.selected.disabled, .datepicker table tr td.selected:hover.disabled, .datepicker table tr td.selected.disabled.disabled, .datepicker table tr td.selected.disabled:hover.disabled, .datepicker table tr td.selected[disabled], .datepicker table tr td.selected:hover[disabled], .datepicker table tr td.selected.disabled[disabled], .datepicker table tr td.selected.disabled:hover[disabled], fieldset[disabled] .datepicker table tr td.selected, fieldset[disabled] .datepicker table tr td.selected:hover, fieldset[disabled] .datepicker table tr td.selected.disabled, fieldset[disabled] .datepicker table tr td.selected.disabled:hover, .datepicker table tr td.selected.disabled:hover, .datepicker table tr td.selected:hover.disabled:hover, .datepicker table tr td.selected.disabled.disabled:hover, .datepicker table tr td.selected.disabled:hover.disabled:hover, .datepicker table tr td.selected[disabled]:hover, .datepicker table tr td.selected:hover[disabled]:hover, .datepicker table tr td.selected.disabled[disabled]:hover, .datepicker table tr td.selected.disabled:hover[disabled]:hover, fieldset[disabled] .datepicker table tr td.selected:hover, fieldset[disabled] .datepicker table tr td.selected:hover:hover, fieldset[disabled] .datepicker table tr td.selected.disabled:hover, fieldset[disabled] .datepicker table tr td.selected.disabled:hover:hover, .datepicker table tr td.selected.disabled:focus, .datepicker table tr td.selected:hover.disabled:focus, .datepicker table tr td.selected.disabled.disabled:focus, .datepicker table tr td.selected.disabled:hover.disabled:focus, .datepicker table tr td.selected[disabled]:focus, .datepicker table tr td.selected:hover[disabled]:focus, .datepicker table tr td.selected.disabled[disabled]:focus, .datepicker table tr td.selected.disabled:hover[disabled]:focus, fieldset[disabled] .datepicker table tr td.selected:focus, fieldset[disabled] .datepicker table tr td.selected:hover:focus, fieldset[disabled] .datepicker table tr td.selected.disabled:focus, fieldset[disabled] .datepicker table tr td.selected.disabled:hover:focus, .datepicker table tr td.selected.disabled:active, .datepicker table tr td.selected:hover.disabled:active, .datepicker table tr td.selected.disabled.disabled:active, .datepicker table tr td.selected.disabled:hover.disabled:active, .datepicker table tr td.selected[disabled]:active, .datepicker table tr td.selected:hover[disabled]:active, .datepicker table tr td.selected.disabled[disabled]:active, .datepicker table tr td.selected.disabled:hover[disabled]:active, fieldset[disabled] .datepicker table tr td.selected:active, fieldset[disabled] .datepicker table tr td.selected:hover:active, fieldset[disabled] .datepicker table tr td.selected.disabled:active, fieldset[disabled] .datepicker table tr td.selected.disabled:hover:active, .datepicker table tr td.selected.disabled.active, .datepicker table tr td.selected:hover.disabled.active, .datepicker table tr td.selected.disabled.disabled.active, .datepicker table tr td.selected.disabled:hover.disabled.active, .datepicker table tr td.selected[disabled].active, .datepicker table tr td.selected:hover[disabled].active, .datepicker table tr td.selected.disabled[disabled].active, .datepicker table tr td.selected.disabled:hover[disabled].active, fieldset[disabled] .datepicker table tr td.selected.active, fieldset[disabled] .datepicker table tr td.selected:hover.active, fieldset[disabled] .datepicker table tr td.selected.disabled.active, fieldset[disabled] .datepicker table tr td.selected.disabled:hover.active {
        background-color: #999;
        border-color: #555
    }

    .datepicker table tr td.active, .datepicker table tr td.active:hover, .datepicker table tr td.active.disabled, .datepicker table tr td.active.disabled:hover {
        color: #fff;
        background-color: #428bca;
        border-color: #357ebd;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, .25)
    }

    .datepicker table tr td.active:hover, .datepicker table tr td.active:hover:hover, .datepicker table tr td.active.disabled:hover, .datepicker table tr td.active.disabled:hover:hover, .datepicker table tr td.active:focus, .datepicker table tr td.active:hover:focus, .datepicker table tr td.active.disabled:focus, .datepicker table tr td.active.disabled:hover:focus, .datepicker table tr td.active:active, .datepicker table tr td.active:hover:active, .datepicker table tr td.active.disabled:active, .datepicker table tr td.active.disabled:hover:active, .datepicker table tr td.active.active, .datepicker table tr td.active:hover.active, .datepicker table tr td.active.disabled.active, .datepicker table tr td.active.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.active, .open .dropdown-toggle.datepicker table tr td.active:hover, .open .dropdown-toggle.datepicker table tr td.active.disabled, .open .dropdown-toggle.datepicker table tr td.active.disabled:hover {
        color: #fff;
        background-color: #3276b1;
        border-color: #285e8e
    }

    .datepicker table tr td.active:active, .datepicker table tr td.active:hover:active, .datepicker table tr td.active.disabled:active, .datepicker table tr td.active.disabled:hover:active, .datepicker table tr td.active.active, .datepicker table tr td.active:hover.active, .datepicker table tr td.active.disabled.active, .datepicker table tr td.active.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td.active, .open .dropdown-toggle.datepicker table tr td.active:hover, .open .dropdown-toggle.datepicker table tr td.active.disabled, .open .dropdown-toggle.datepicker table tr td.active.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.active.disabled, .datepicker table tr td.active:hover.disabled, .datepicker table tr td.active.disabled.disabled, .datepicker table tr td.active.disabled:hover.disabled, .datepicker table tr td.active[disabled], .datepicker table tr td.active:hover[disabled], .datepicker table tr td.active.disabled[disabled], .datepicker table tr td.active.disabled:hover[disabled], fieldset[disabled] .datepicker table tr td.active, fieldset[disabled] .datepicker table tr td.active:hover, fieldset[disabled] .datepicker table tr td.active.disabled, fieldset[disabled] .datepicker table tr td.active.disabled:hover, .datepicker table tr td.active.disabled:hover, .datepicker table tr td.active:hover.disabled:hover, .datepicker table tr td.active.disabled.disabled:hover, .datepicker table tr td.active.disabled:hover.disabled:hover, .datepicker table tr td.active[disabled]:hover, .datepicker table tr td.active:hover[disabled]:hover, .datepicker table tr td.active.disabled[disabled]:hover, .datepicker table tr td.active.disabled:hover[disabled]:hover, fieldset[disabled] .datepicker table tr td.active:hover, fieldset[disabled] .datepicker table tr td.active:hover:hover, fieldset[disabled] .datepicker table tr td.active.disabled:hover, fieldset[disabled] .datepicker table tr td.active.disabled:hover:hover, .datepicker table tr td.active.disabled:focus, .datepicker table tr td.active:hover.disabled:focus, .datepicker table tr td.active.disabled.disabled:focus, .datepicker table tr td.active.disabled:hover.disabled:focus, .datepicker table tr td.active[disabled]:focus, .datepicker table tr td.active:hover[disabled]:focus, .datepicker table tr td.active.disabled[disabled]:focus, .datepicker table tr td.active.disabled:hover[disabled]:focus, fieldset[disabled] .datepicker table tr td.active:focus, fieldset[disabled] .datepicker table tr td.active:hover:focus, fieldset[disabled] .datepicker table tr td.active.disabled:focus, fieldset[disabled] .datepicker table tr td.active.disabled:hover:focus, .datepicker table tr td.active.disabled:active, .datepicker table tr td.active:hover.disabled:active, .datepicker table tr td.active.disabled.disabled:active, .datepicker table tr td.active.disabled:hover.disabled:active, .datepicker table tr td.active[disabled]:active, .datepicker table tr td.active:hover[disabled]:active, .datepicker table tr td.active.disabled[disabled]:active, .datepicker table tr td.active.disabled:hover[disabled]:active, fieldset[disabled] .datepicker table tr td.active:active, fieldset[disabled] .datepicker table tr td.active:hover:active, fieldset[disabled] .datepicker table tr td.active.disabled:active, fieldset[disabled] .datepicker table tr td.active.disabled:hover:active, .datepicker table tr td.active.disabled.active, .datepicker table tr td.active:hover.disabled.active, .datepicker table tr td.active.disabled.disabled.active, .datepicker table tr td.active.disabled:hover.disabled.active, .datepicker table tr td.active[disabled].active, .datepicker table tr td.active:hover[disabled].active, .datepicker table tr td.active.disabled[disabled].active, .datepicker table tr td.active.disabled:hover[disabled].active, fieldset[disabled] .datepicker table tr td.active.active, fieldset[disabled] .datepicker table tr td.active:hover.active, fieldset[disabled] .datepicker table tr td.active.disabled.active, fieldset[disabled] .datepicker table tr td.active.disabled:hover.active {
        background-color: #428bca;
        border-color: #357ebd
    }

    .datepicker table tr td span {
        display: block;
        width: 23%;
        height: 54px;
        line-height: 54px;
        float: left;
        margin: 1%;
        cursor: pointer;
        border-radius: 4px
    }

    .datepicker table tr td span:hover {
        background: #eee
    }

    .datepicker table tr td span.disabled, .datepicker table tr td span.disabled:hover {
        background: 0 0;
        color: #999;
        cursor: default
    }

    .datepicker table tr td span.active, .datepicker table tr td span.active:hover, .datepicker table tr td span.active.disabled, .datepicker table tr td span.active.disabled:hover {
        color: #fff;
        background-color: #428bca;
        border-color: #357ebd;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, .25)
    }

    .datepicker table tr td span.active:hover, .datepicker table tr td span.active:hover:hover, .datepicker table tr td span.active.disabled:hover, .datepicker table tr td span.active.disabled:hover:hover, .datepicker table tr td span.active:focus, .datepicker table tr td span.active:hover:focus, .datepicker table tr td span.active.disabled:focus, .datepicker table tr td span.active.disabled:hover:focus, .datepicker table tr td span.active:active, .datepicker table tr td span.active:hover:active, .datepicker table tr td span.active.disabled:active, .datepicker table tr td span.active.disabled:hover:active, .datepicker table tr td span.active.active, .datepicker table tr td span.active:hover.active, .datepicker table tr td span.active.disabled.active, .datepicker table tr td span.active.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td span.active, .open .dropdown-toggle.datepicker table tr td span.active:hover, .open .dropdown-toggle.datepicker table tr td span.active.disabled, .open .dropdown-toggle.datepicker table tr td span.active.disabled:hover {
        color: #fff;
        background-color: #3276b1;
        border-color: #285e8e
    }

    .datepicker table tr td span.active:active, .datepicker table tr td span.active:hover:active, .datepicker table tr td span.active.disabled:active, .datepicker table tr td span.active.disabled:hover:active, .datepicker table tr td span.active.active, .datepicker table tr td span.active:hover.active, .datepicker table tr td span.active.disabled.active, .datepicker table tr td span.active.disabled:hover.active, .open .dropdown-toggle.datepicker table tr td span.active, .open .dropdown-toggle.datepicker table tr td span.active:hover, .open .dropdown-toggle.datepicker table tr td span.active.disabled, .open .dropdown-toggle.datepicker table tr td span.active.disabled:hover {
        background-image: none
    }

    .datepicker table tr td span.active.disabled, .datepicker table tr td span.active:hover.disabled, .datepicker table tr td span.active.disabled.disabled, .datepicker table tr td span.active.disabled:hover.disabled, .datepicker table tr td span.active[disabled], .datepicker table tr td span.active:hover[disabled], .datepicker table tr td span.active.disabled[disabled], .datepicker table tr td span.active.disabled:hover[disabled], fieldset[disabled] .datepicker table tr td span.active, fieldset[disabled] .datepicker table tr td span.active:hover, fieldset[disabled] .datepicker table tr td span.active.disabled, fieldset[disabled] .datepicker table tr td span.active.disabled:hover, .datepicker table tr td span.active.disabled:hover, .datepicker table tr td span.active:hover.disabled:hover, .datepicker table tr td span.active.disabled.disabled:hover, .datepicker table tr td span.active.disabled:hover.disabled:hover, .datepicker table tr td span.active[disabled]:hover, .datepicker table tr td span.active:hover[disabled]:hover, .datepicker table tr td span.active.disabled[disabled]:hover, .datepicker table tr td span.active.disabled:hover[disabled]:hover, fieldset[disabled] .datepicker table tr td span.active:hover, fieldset[disabled] .datepicker table tr td span.active:hover:hover, fieldset[disabled] .datepicker table tr td span.active.disabled:hover, fieldset[disabled] .datepicker table tr td span.active.disabled:hover:hover, .datepicker table tr td span.active.disabled:focus, .datepicker table tr td span.active:hover.disabled:focus, .datepicker table tr td span.active.disabled.disabled:focus, .datepicker table tr td span.active.disabled:hover.disabled:focus, .datepicker table tr td span.active[disabled]:focus, .datepicker table tr td span.active:hover[disabled]:focus, .datepicker table tr td span.active.disabled[disabled]:focus, .datepicker table tr td span.active.disabled:hover[disabled]:focus, fieldset[disabled] .datepicker table tr td span.active:focus, fieldset[disabled] .datepicker table tr td span.active:hover:focus, fieldset[disabled] .datepicker table tr td span.active.disabled:focus, fieldset[disabled] .datepicker table tr td span.active.disabled:hover:focus, .datepicker table tr td span.active.disabled:active, .datepicker table tr td span.active:hover.disabled:active, .datepicker table tr td span.active.disabled.disabled:active, .datepicker table tr td span.active.disabled:hover.disabled:active, .datepicker table tr td span.active[disabled]:active, .datepicker table tr td span.active:hover[disabled]:active, .datepicker table tr td span.active.disabled[disabled]:active, .datepicker table tr td span.active.disabled:hover[disabled]:active, fieldset[disabled] .datepicker table tr td span.active:active, fieldset[disabled] .datepicker table tr td span.active:hover:active, fieldset[disabled] .datepicker table tr td span.active.disabled:active, fieldset[disabled] .datepicker table tr td span.active.disabled:hover:active, .datepicker table tr td span.active.disabled.active, .datepicker table tr td span.active:hover.disabled.active, .datepicker table tr td span.active.disabled.disabled.active, .datepicker table tr td span.active.disabled:hover.disabled.active, .datepicker table tr td span.active[disabled].active, .datepicker table tr td span.active:hover[disabled].active, .datepicker table tr td span.active.disabled[disabled].active, .datepicker table tr td span.active.disabled:hover[disabled].active, fieldset[disabled] .datepicker table tr td span.active.active, fieldset[disabled] .datepicker table tr td span.active:hover.active, fieldset[disabled] .datepicker table tr td span.active.disabled.active, fieldset[disabled] .datepicker table tr td span.active.disabled:hover.active {
        background-color: #428bca;
        border-color: #357ebd
    }

    .datepicker table tr td span.old, .datepicker table tr td span.new {
        color: #999
    }

    .datepicker .datepicker-switch {
        width: 145px
    }

    .datepicker thead tr:first-child th, .datepicker tfoot tr th {
        cursor: pointer
    }

    .datepicker thead tr:first-child th:hover, .datepicker tfoot tr th:hover {
        background: #eee
    }

    .datepicker .cw {
        font-size: 10px;
        width: 12px;
        padding: 0 2px 0 5px;
        vertical-align: middle
    }

    .datepicker thead tr:first-child .cw {
        cursor: default;
        background-color: transparent
    }

    .input-group.date .input-group-addon {
        cursor: pointer
    }

    .input-daterange {
        width: 100%
    }

    .input-daterange input {
        text-align: center
    }

    .input-daterange input:first-child {
        border-radius: 3px 0 0 3px
    }

    .input-daterange input:last-child {
        border-radius: 0 3px 3px 0
    }

    .input-daterange .input-group-addon {
        width: auto;
        min-width: 16px;
        padding: 4px 5px;
        font-weight: 400;
        line-height: 1.42857143;
        text-align: center;
        text-shadow: 0 1px 0 #fff;
        vertical-align: middle;
        background-color: #eee;
        border: solid #ccc;
        border-width: 1px 0;
        margin-left: -5px;
        margin-right: -5px
    }


    .bottom {
        position: absolute;
        bottom: 0;
        width: 100%;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php
    if ($this->session->flashdata('add_testing')) {
        $msg = $this->session->flashdata('add_testing');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    if ($this->session->flashdata('update_testing')) {
        $msg = $this->session->flashdata('update_testing');
        ?>
        <div class="alert alert-success alert-dismissible" onclick="this.classList.add('hidden')">
            <h4><?php echo $msg['message']; ?></h4>
        </div>
        <?php
    }
    ?>
    <div id="delete_testing" onclick="this.classList.add('hidden')">
    </div>
    <section class="content-header">
        <h1>
            Testing Tracker
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="groups index large-12 medium-12 columns content">
            <?php if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
            <h4 style="margin-bottom: 25px;">
                <?php } else { ?>
                <h4 style="margin-bottom: 75px;">
                    <?php }
                    if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                        <a href="<?php echo site_url(); ?>/testing_tracker/add" class="btn btn-primary">Add Testing</a>
                    <?php } ?>
                    <div class="col-md-11" style="float: right;">

                        <div class="col-md-2 form-group" id="from_div">
                            <div class="input select">
                                <label for="Material-Type">Client</label>

                                <select name="client_id" class="form-control" id="client_id">
                                    <option value="">Please select client</option>
                                    <?php
                                    foreach ($clients as $c) {
                                        if ($c->id == $t->client_id) {
                                            $selected = ' selected';
                                        } else {
                                            $selected = '';
                                        }
                                        echo '<option value = ' . $c->id . $selected . ' > ' . $c->client_code . ' </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 form-group" id="from_div">
                            <div class="input text required">
                                <label for="Client-Product">Client Product</label>
                                <select name="client_product_id" class="form-control" id="client_product_id">
                                    <option value="">Please select client product</option>
                                    <?php
                                    foreach ($client_products as $cp) {

                                        $selected = '';

                                        echo '<option value=' . $cp->id . $selected . '>' . $cp->name . ' ' . $cp->strength . $cp->short_name . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 form-group" id="from_div">
                            <b>From Date</b>
                            <input type="text" autocomplete="off" class="form-control" placeholder="From Date"
                                   id="from_date" name="from_date">
                        </div>
                        <div class="col-md-2 form-group" id="to_div">
                            <b>To Date</b>
                            <input type="text" autocomplete="off" class="form-control" placeholder="To Date"
                                   id="to_date" name="to_date">
                        </div>
                        <div class="col-md-2 form-group" id="status_div">
                            <b>Status</b>
                            <select class="form-control" name="status" id="status">
                                <option value="">Please select status</option>
                                <option value="1">Pending</option>
                                <option value="2">On Going</option>
                                <option value="3">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <br/>
                            <input type="button" class="btn btn-primary" id="search_btn" name="search_btn"
                                   value="Search"/>
                        </div>
                    </div>
                </h4>


                <div class="box">
                    <div class="box-body">

                        <table id="datatable" style="margin-top:0px" class="table table-bordered table-striped nowrap" style="width: 100%;">
                            <thead>
                            <tr>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Reference No.</th>
                                <th>Product Name</th>
                                <th>Batch/Lot Number</th>
                                <th>Expiry/Re-Test Date</th>
                                <th>Quantity</th>
                                <th>Packsize</th>
                                <th>Unit</th>
                                <th>Client</th>
                                <!--<th>Product Description</th>-->
                                <th>Created By</th>
                                <!--                                <th style="display:none">Receipt Date</th>
                                                                <th style="display:none">Client</th>
                                                                <th style="display:none">Analysis End Date</th>
                                                                <th style="display:none">COA Sent Date</th>-->
                                <th>Receipt Date</th>
                                <th>Client</th>
                                <th> Is invoice sent?</th>
                                <th>Analysis End Date</th>
                                <th>COA Sent Date</th>
                                <th>Material Description</th>
                                <th>Addition Notes.</th>
                                <th>Analysis Start Date.</th>
                                <th>Days Taken.</th>
                                <th>Plan</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php /* foreach ($testing as $t) {
                              $test = $this->Testing_tracker_model->view_testing($t->t_id);

                              foreach ($test as $t1) {

                              }

                              $reference = $this->pdf_model->get_ref($t1->client_product_id, $t1->client_id);

                              ?>
                              <tr>
                              <td>
                              <?php
                              if (!(empty($reference))) {
                              foreach ($reference as $ref) {

                              }
                              ?>

                              &nbsp;
                              <input type="hidden" id="location_id" value="<?php echo $t->loc_id; ?>">
                              <?php
                              if ($permissions->view_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              ?>
                              <a href="<?php echo site_url(); ?>/testing_tracker/view/<?php echo $t->t_id; ?>" class="btn btn-primary">View</a>
                              <?php
                              }

                              if ($permissions->edit_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              if ($t->created_by !== $this->session->userdata('id')) {

                              if ($permissions->edit_rec === '1') {
                              $edit_disabled = '';
                              }
                              } else {
                              $edit_disabled = ' disabled';
                              }
                              if ($t->coa_sent_date !== "0000-00-00" || $t->coa_sent_date === "") {
                              $edit_disabled = ' disabled';
                              }
                              ?>
                              <a href="<?php echo site_url(); ?>/testing_tracker/edit/<?php echo $t->t_id . '/' . $ref->specification_id; ?>" class="btn btn-primary<?php echo $edit_disabled; ?>">Edit</a>
                              <?php
                              }
                              if ($permissions->delete_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              if ($t->coa_sent_date !== "0000-00-00" || $t->coa_sent_date === "") {
                              $edit_disabled = ' disabled';
                              }
                              if ($this->session->userdata('is_sys_admin') === '1') {
                              $edit_disabled = '';
                              }
                              ?>
                              <button type="button" id="delete" class="btn btn-danger delete <?php echo $edit_disabled; ?>" value="<?php echo $t->t_id; ?>">Delete</button>
                              <?php
                              }
                              if ($ref->is_confirm === '1') {
                              ?><br>
                              <input type="hidden" id="testing_tracker_id" value="<?php echo $t->t_id; ?>">
                              <input type="hidden" id="created_by" value="<?php echo $ref->created_by; ?>">
                              <input type="hidden" id="allow_ws_print" value="<?php echo $t->allow_ws_print; ?>">
                              <input type="hidden" id="sent_for_review" value="<?php echo $t->sent_for_review; ?>">
                              <input type="hidden" id="applied_for_result_approval" value="<?php echo $t->applied_for_result_approval; ?>">
                              <input type="hidden" id="result_confirmed" value="<?php echo $t->result_confirmed; ?>">
                              <input type="hidden" id="is_result" value="<?php echo $t->is_result; ?>">
                              <input type="hidden" id="specification_id" value="<?php echo $ref->specification_id; ?>">
                              <input type="hidden" id='user_id' value="<?php echo $this->session->userdata('id'); ?>">
                              <input type="hidden" id='user_group' value="<?php echo $this->session->userdata('group_name'); ?>">
                              <input type="hidden" id="client_product_id" value="<?php echo $t->client_product_id; ?>">
                              <input type="hidden" id="client_id" value="<?php echo $t->client_id; ?>">
                              <?php
                              if ($permissions->print_worksheet === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              if ($t->allow_ws_print === '0') {
                              $disabled = ' disabled';
                              } else {
                              $disabled = ' ';
                              }
                              ?>
                              <a href="<?php echo site_url(); ?>/print_worksheet/print_pdf/<?php echo $t->t_id; ?>" value="<?php echo $t->t_id; ?>" target="_blank" id="worksheet_<?php echo $ref->specification_id; ?>" style="margin-top:3px; margin-bottom:3px;" class="btn btn-success worksheet <?php echo $disabled; ?>">Worksheet</a>
                              <?php
                              }
                              if ($permissions->enter_result === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              if ($t->s_name === 'Pending') {
                              $result_disabled = 'disabled';
                              } else {
                              $result_disabled = '';
                              }
                              if ($t->coa_sent_date !== "0000-00-00" || $t->coa_sent_date === "") {
                              $result_disabled = ' disabled';
                              }
                              if ($t->applied_for_result_approval == "1") {
                              $result_disabled = ' disabled';
                              }
                              if ($t->sent_for_review === '0' && $t->result_confirmed == '0') {
                              ?>
                              <a href="<?php echo site_url(); ?>/client_specification/enter_result/<?php echo $t->t_id . '/' . $ref->specification_id; ?>" class="btn btn-primary enter_result <?php echo $result_disabled; ?>" style="margin-top: 3px; margin-bottom:3px;">Enter Result</a>
                              <?php } else { ?>
                              <a href="<?php echo site_url(); ?>/client_specification/enter_result/<?php echo $t->t_id . '/' . $ref->specification_id; ?>" class="btn btn-primary enter_result disabled" style="margin-top: 3px; margin-bottom:3px;">Enter Result</a>
                              <?php
                              }
                              }

                              $result_reviewd_by = explode(',', $t->res_reviewed_by);
                              $current_user = $this->session->userdata('id');
                              $allow_review = "true";



                              if ($permissions->review_coa === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                              if ($current_user !== $t->created_by || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {

                              if ($t->sent_for_review === '1' && ($allow_review == "true" || $this->session->userdata('is_sys_admin') === '1')) {
                              ?>
                              <a href="<?php echo site_url(); ?>/client_specification/review_generate_coa/<?php echo $t->t_id . '/' . $ref->specification_id; ?>" class="btn btn-success review_and_generate_coa">Review</a>
                              <?php } else { ?>
                              <a href="<?php echo site_url(); ?>/client_specification/review_generate_coa/<?php echo $t->t_id . '/' . $ref->specification_id; ?>" class="btn btn-success review_and_generate_coa disabled">Review</a>
                              <?php
                              }
                              }
                              }
                              if ($permissions->approve_coa === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              if ($current_user !== $t->created_by || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              if ($t->applied_for_result_approval === '1' && ($this->session->userdata('group_name') == "QA" || $this->session->userdata('is_sys_admin') === '1')) {
                              ?>
                              <br><a href="<?php echo site_url(); ?>/client_specification/review_generate_coa/<?php echo $t->t_id . '/' . $ref->specification_id; ?>" class="btn btn-success review_and_generate_coa">Approve</a>
                              <?php } else { ?>
                              <br><a href="<?php echo site_url(); ?>/client_specification/review_generate_coa/<?php echo $t->t_id . '/' . $ref->specification_id; ?>" class="btn btn-success review_and_generate_coa disabled">Approve</a>
                              <?php
                              }
                              }
                              }
                              if ($permissions->print_coa === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') {
                              $coa_disabled = '';
                              if ($t->result_confirmed === '1') {
                              if ($this->session->userdata('group_name') == "QA" || $this->session->userdata('is_sys_admin') === '1') {
                              //$coa_disabled = ' ';
                              if ($t->allow_coa_print == "1") {
                              $coa_disabled = '';
                              } else {
                              $coa_disabled = 'disabled';
                              }
                              } else {


                              if ($t->allow_coa_print == "1") {
                              $coa_disabled = '';
                              } else {
                              $coa_disabled = 'disabled';
                              }
                              }
                              } else {
                              $coa_disabled = 'disabled';
                              }
                              ?>
                              <a href="<?php echo site_url(); ?>/print_coa/print_pdf/<?php echo $t->t_id; ?>" target="_blank" class="btn btn-success print_coa <?php echo $coa_disabled; ?>">Print COA</a>
                              <?php
                              }
                              }

                              $allow_print = "disabled=''";
                              if ($t->allow_print_label == "1") {
                              $allow_print = "";
                              }
                              ?>
                              <a <?php echo $allow_print; ?> target="_blank" href="<?php echo site_url(); ?>/generate_barcode/generate_barcode_print/<?php echo $t->arc_ref; ?>/<?php echo $t->qty; ?>/testingtracker" class="btn btn-success print_barcode">Print Label</a>

                              <?php } ?>
                              </td>
                              <td id="id">
                              <?php echo "<font style='display:none;'>" . $t->s_id . "</font>"; ?>
                              <span class="col-sm-3 col-sm-push-4" style="width:15px; height: 30px; border-radius: 50px; background-color: <?php echo $t->color; ?> "/>
                              </td>
                              <td id="arc_ref"><?php echo $t->arc_ref; ?></td>
                              <td><a href="<?php echo site_url(); ?>/client_products/view/<?php echo $t->cp_id; ?>"><?php echo $t->cp_name . ' ' . $t->strength . $t->short_name; ?></a></td>
                              <td><?php echo $t->batch_no; ?></td>
                              <td><?php echo $t->expiry_date; ?></td>
                              <td><?php echo $t->qty; ?></td>
                              <td><?php echo $t->packsize; ?></td>
                              <td><?php echo $t->short_name; ?></td>
                              <td><a href="<?php echo site_url(); ?>/clients/view/<?php echo $t->c_id; ?>"><?php echo $t->c_code . ' - ' . $t->c_name; ?></a></td>
                              <td><?php echo $t->username . ' ' . date('d-M-Y H:i:s', strtotime($t->created)); ?></td>
                              <td style="display:none"><?php echo date('d/M/Y', strtotime($t->date)); ?></td>
                              <td style="display:none"><?php echo $t->c_code; ?></td>
                              <?php
                              $coa_sent_date = "";
                              $analysis_end_date = "";
                              if ($t->analysis_end_date !== "0000-00-00") {
                              $analysis_end_date = date('d/M/Y', strtotime($t->analysis_end_date));
                              }
                              if ($t->coa_sent_date !== "0000-00-00") {
                              $coa_sent_date = date('d/M/Y', strtotime($t->coa_sent_date));
                              }
                              ?>

                              <td style="display:none"><?php echo $analysis_end_date; ?></td>
                              <td style="display:none"><?php echo $coa_sent_date; ?></td>

                              </tr>
                              <?php } */ ?>
                            </tbody>
                        </table>
                    </div><!-- /.box-body -->
                </div><!-- /.box -->
    </section><!-- /.content -->
</div><!-- /.box -->
<div id="fade-wrapper"></div>
<style>
    #fade-wrapper {
        display: none;
        position: fixed;
        height: 100vh;
        width: 100vw;
        background: rgba(0, 0, 0, 0.5);
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', '.print_barcode', function () {
            $(this).attr('disabled', 'disabled');
        });
        $(document).on('click', '.print_coa', function () {
            $(this).attr('disabled', 'disabled');
        });
        $(document).on('click', '.worksheet', function () {
            $(this).attr('disabled', 'disabled');
        });

        $('#client_id').change(function () {
            var material_type_id = $('#material_type_id').val();
            var client_id = $('#client_id').val();
            if (material_type_id !== '' && client_id !== '') {
                $.ajax(
                    {
                        type: 'POST',
                        url: site_url + "/testing_tracker/get_client_product_search",
                        data: {
                            'material_type_id': material_type_id,
                            'client_id': client_id
                        },
                        success: function (data) {
                            $('#client_product_id').html(data);
                        }
                    });
            }
            if (client_id === '') {
                $('#client_product_id').html('<option value=""> - - - - - Select Product - - - - - </option>');
                //$('#specification_version').html('<option value=""> - - - - - Select Specification Version - - - - - </option>');
            }
        });
        $(document).on('click', '.send_invoice', function (e) {
            e.preventDefault();
            var id = $(this).attr('data-tid');
            swal({
                title: "Are you sure?",
                text: "You want to send invoice?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function () {
                $.ajax(
                    {
                        type: "POST",
                        url: site_url + "/testing_tracker/send_invoice",
                        data: {
                            'id': id,
                        },
                        success: function (data) {
                        }
                    });
                swal("Sent", "Invoice sent successfullt.", "success");
            });
        });

    });
    $(document).ready(function () {
        $('#from_date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true,
            orientation: 'auto'
        });
        $('#to_date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true,
            orientation: 'auto'
        });

        $('#search_btn').click(function () {

            if ($('#from_date').val() != "") {
                if ($('#to_date').val() == "") {

                    swal({
                        title: "Error",
                        text: "Please select both start and end date",
                        type: "warning",
                        showCancelButton: false,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Ok",
                        closeOnConfirm: true
                    });
                    return false;
                }
            }
            if ($('#to_date').val() != "") {
                if ($('#from_date').val() == "") {
                    swal({
                        title: "Error",
                        text: "Please select both start and end date",
                        type: "warning",
                        showCancelButton: false,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Ok",
                        closeOnConfirm: true
                    });
                    return false;
                }
            }

            $('#datatable').dataTable().fnDestroy();

            $('#datatable').DataTable({
                "bProcessing": true,
                "processing": true,
                "bServerSide": true,
                "deferRender": true,
                'bDestroy': true,
                "bInfo": true,
                "bJQueryUI": true,
                "sServerMethod": "GET",
                "sAjaxSource": site_url + "testing_tracker/get_data",
                "fnServerData": function (sSource, aoData, fnCallback, oSettings) {
                    oSettings.jqXHR = $.ajax({
                        "dataType": 'json',
                        "type": "POST",
                        "url": sSource,
                        "data": aoData,
                        "success": fnCallback
                    });
//                    alert(aoData);
//                    alert(table.data().count());
//                    "deferLoading": true,
                },
                "fnPreDrawCallback": function () {
                    $('#fade-wrapper').fadeIn();
                },
                "fnDrawCallback": function (oSettings) {
                    total_rows = (oSettings._iRecordsTotal);
                    $('#fade-wrapper').fadeOut();
//                    alert(total_rows);
                },
//                "deferLoading": total_rows,
                "fnServerParams": function (aoData) {

                    aoData.push({
                        "name": "from_date",
                        "value": $('#from_date').val()
                    });
                    aoData.push({
                        "name": "to_date",
                        "value": $('#to_date').val()
                    });
                    aoData.push({
                        "name": "status",
                        "value": $('#status').val()
                    });
                    aoData.push({
                        "name": "client_id",
                        "value": $('#client_id').val()
                    });
                    aoData.push({
                        "name": "client_product_id",
                        "value": $('#client_product_id').val()
                    });
                },
                "iDisplayLength": 50,
                "aLengthMenu": [[10, 25, 50, 100, 200, -1], [10, 25, 50, 100, 200, "All"]],
//            "aaSorting": [[0, 'asc']],
                "aoColumns": [
                    {"bVisible": true, "bSearchable": false, "bSortable": false},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": false},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": true, "bSearchable": true, "bSortable": false},
                    {"bVisible": true, "bSearchable": true, "bSortable": true},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false},
                    {"bVisible": false, "bSearchable": false, "bSortable": false}
                ],
                "language": [{
                    "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
                }],
                "scrollX": 2100,
                dom: 'lBfrtip',
                buttons: [
                    {
                        extend: 'copy',
                        exportOptions: {
//                            columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 14, 15]
                            columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 18, 14, 15, 19, 5,20]
                        }
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
//                            columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 14, 15]
                            columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 18, 14, 15, 19, 5,20]
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
//                            columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 14, 15]
                            columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 18, 14, 15, 19, 5,20]

                        }
                    }
                ]

            });
        });

        $('#datatable').DataTable({
//            "sScrollY": "1400px",
            "bProcessing": true,
            "processing": true,
            "bServerSide": true,
            "deferRender": true,
            'bDestroy': true,
            "bInfo": true,
            "bJQueryUI": true,
            "sServerMethod": "GET",
            "sAjaxSource": site_url + "testing_tracker/get_data",
            "fnServerData": function (sSource, aoData, fnCallback, oSettings) {
                oSettings.jqXHR = $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "success": fnCallback
                });
//                    alert(aoData);
//                    alert(table.data().count());
//                    "deferLoading": true,
            },
            "fnPreDrawCallback": function () {
                $('#fade-wrapper').fadeIn();
            },
            "fnDrawCallback": function (oSettings) {
                total_rows = (oSettings._iRecordsTotal);
                $('#fade-wrapper').fadeOut();
//                    alert(total_rows);
            },
//                "deferLoading": total_rows,
            "fnServerParams": function (aoData) {
//                alert('')
                aoData.push({
                    "name": "from_date",
                    "value": $('#from_date').val()
                });
                aoData.push({
                    "name": "to_date",
                    "value": $('#to_date').val()
                });
                aoData.push({
                    "name": "status",
                    "value": $('#status').val()
                });
                aoData.push({
                    "name": "client_id",
                    "value": $('#client_id').val()
                });
                aoData.push({
                    "name": "client_product_id",
                    "value": $('#client_product_id').val()
                });
            },
            "iDisplayLength": 50,
            "aLengthMenu": [[10, 25, 50, 100, 200, -1], [10, 25, 50, 100, 200, "All"]],
//            "aaSorting": [[0, 'asc']],
            "aoColumns": [
                {"bVisible": true, "bSearchable": false, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": true, "bSearchable": true, "bSortable": false},
                {"bVisible": true, "bSearchable": true, "bSortable": true},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false},
                {"bVisible": false, "bSearchable": false, "bSortable": false}
            ],
            "language": [{
                "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
            }],
            "scrollX": 2100,
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {
                        columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 18, 14, 15, 19, 5,20]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
//                        columns: [11, 2, 3, 4, 16, 17,6,7,8, 12, 13, 14, 15]
                        columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 18, 14, 15, 19, 5,20]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
//                        columns: [11, 2, 3, 4, 16, 17, 6,7,8, 12, 13, 14, 15]
                        columns: [11, 2, 3, 4, 16, 17, 6, 7, 8, 12, 13, 18, 14, 15, 19, 5,20]

                    }
                }
            ]

        });
        /* var allow_ws_print = $('#allow_ws_print').val();
         var sent_for_review = $('#sent_for_review').val();
         var is_result = $('#is_result').val();
         var created_by = $('#created_by').val();
         var user_id = $('#user_id').val();
         var user_group = $('#user_group').val();
         var applied_for_result_approval = $('#applied_for_result_approval').val();
         var result_confirmed = $('#result_confirmed').val();
         
         if (created_by !== user_id && sent_for_review === '1' && user_group !== 'QA')
         {
         $('.review_and_generate_coa').removeClass('disabled');
         }
         if (created_by !== user_id && applied_for_result_approval === '1' && user_group === 'QA')
         {
         $('.review_and_generate_coa').removeClass('disabled');
         }*/


        /* if (result_confirmed === '1')
         {
         $('.enter_result').addClass('disabled', true);
         $('.review_and_generate_coa').addClass('disabled', true);
         }*/


        /*  $(function ()
         {
         var table = $("#datatable").DataTable({
         "bPaginate": true,
         "bLengthChange": true,
         "bFilter": true,
         "bSort": true,
         "bInfo": true,
         "bAutoWidth": false,
         "scrollX": 2100,
         dom: 'lBfrtip',
         buttons: [
         {
         extend: 'copy',
         exportOptions: {
         columns: [11, 2, 3, 4, 12, 13, 14]
         }
         },
         {
         extend: 'csv',
         exportOptions: {
         columns: [11, 2, 3, 4, 12, 13, 14]
         }
         },
         {
         extend: 'excel',
         exportOptions: {
         columns: [11, 2, 3, 4, 12, 13, 14]
         }
         }
         ]
         });
         //            table.buttons().container()
         //                    .appendTo($('.col-sm-6:eq(0)', table.table().container()));
         });*/
        $(document).on('click', '.worksheet', function () {
//            var client_product_id = $(this).closest('td').find('#client_product_id').val();
//            var client_id = $(this).closest('td').find('#client_id').val();
            var testing_tracker_id = $(this).closest('td').find('#testing_tracker_id').val();
            var specification_id = $(this).closest('td').find('#specification_id').val();
//            $.ajax(
//                    {
//                        type: "POST",
//                        url: site_url + "/testing_tracker/print_worksheet_allow",
//                        data: {
//                            'testing_tracker_id': testing_tracker_id
//                        },
//                        success: function (data)
//                        {
            $('#worksheet_' + specification_id).addClass("disabled", true);
//                        }
//                    });
        });
        $(document).on('click', '#delete', function () {
            var obj = $(this);
            var id = $(this).val();
            var location_id = $(this).closest('td').find('#location_id').val();
            var arc_ref = $(this).closest('tr').find('#sname').val();
            swal({
                title: "Are you sure?",
                text: "You will not be able recover this record",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes delete it!",
                closeOnConfirm: false
            }, function () {
                $.ajax(
                    {
                        type: "POST",
                        url: site_url + "/testing_tracker/delete",
                        data: {
                            'id': id,
                            'location_id': location_id,
                            'arc_ref': arc_ref
                        },
                        success: function (data) {
                            obj.closest('tr').remove();
                        }
                    });
                swal("Deleted", "Record  has been deleted.", "success");
            });
        });
    });
</script>