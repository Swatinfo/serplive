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

    .datepicker>div {
        display: none
    }

    .datepicker.days .datepicker-days,
    .datepicker.months .datepicker-months,
    .datepicker.years .datepicker-years {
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

    .datepicker table tr td,
    .datepicker table tr th {
        text-align: center;
        width: 30px;
        height: 30px;
        border-radius: 4px;
        border: none
    }

    .table-striped .datepicker table tr td,
    .table-striped .datepicker table tr th {
        background-color: transparent
    }

    .datepicker table tr td.day:hover,
    .datepicker table tr td.day.focused {
        background: #eee;
        cursor: pointer
    }

    .datepicker table tr td.old,
    .datepicker table tr td.new {
        color: #999
    }

    .datepicker table tr td.disabled,
    .datepicker table tr td.disabled:hover {
        background: 0 0;
        color: #999;
        cursor: default
    }

    .datepicker table tr td.highlighted {
        background: #d9edf7;
        border-radius: 0
    }

    .datepicker table tr td.today,
    .datepicker table tr td.today:hover,
    .datepicker table tr td.today.disabled,
    .datepicker table tr td.today.disabled:hover {
        color: #000;
        background-color: #ffdb99;
        border-color: #ffb733
    }

    .datepicker table tr td.today:hover,
    .datepicker table tr td.today:hover:hover,
    .datepicker table tr td.today.disabled:hover,
    .datepicker table tr td.today.disabled:hover:hover,
    .datepicker table tr td.today:focus,
    .datepicker table tr td.today:hover:focus,
    .datepicker table tr td.today.disabled:focus,
    .datepicker table tr td.today.disabled:hover:focus,
    .datepicker table tr td.today:active,
    .datepicker table tr td.today:hover:active,
    .datepicker table tr td.today.disabled:active,
    .datepicker table tr td.today.disabled:hover:active,
    .datepicker table tr td.today.active,
    .datepicker table tr td.today:hover.active,
    .datepicker table tr td.today.disabled.active,
    .datepicker table tr td.today.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.today,
    .open .dropdown-toggle.datepicker table tr td.today:hover,
    .open .dropdown-toggle.datepicker table tr td.today.disabled,
    .open .dropdown-toggle.datepicker table tr td.today.disabled:hover {
        color: #000;
        background-color: #ffcd70;
        border-color: #f59e00
    }

    .datepicker table tr td.today:active,
    .datepicker table tr td.today:hover:active,
    .datepicker table tr td.today.disabled:active,
    .datepicker table tr td.today.disabled:hover:active,
    .datepicker table tr td.today.active,
    .datepicker table tr td.today:hover.active,
    .datepicker table tr td.today.disabled.active,
    .datepicker table tr td.today.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.today,
    .open .dropdown-toggle.datepicker table tr td.today:hover,
    .open .dropdown-toggle.datepicker table tr td.today.disabled,
    .open .dropdown-toggle.datepicker table tr td.today.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.today.disabled,
    .datepicker table tr td.today:hover.disabled,
    .datepicker table tr td.today.disabled.disabled,
    .datepicker table tr td.today.disabled:hover.disabled,
    .datepicker table tr td.today[disabled],
    .datepicker table tr td.today:hover[disabled],
    .datepicker table tr td.today.disabled[disabled],
    .datepicker table tr td.today.disabled:hover[disabled],
    fieldset[disabled] .datepicker table tr td.today,
    fieldset[disabled] .datepicker table tr td.today:hover,
    fieldset[disabled] .datepicker table tr td.today.disabled,
    fieldset[disabled] .datepicker table tr td.today.disabled:hover,
    .datepicker table tr td.today.disabled:hover,
    .datepicker table tr td.today:hover.disabled:hover,
    .datepicker table tr td.today.disabled.disabled:hover,
    .datepicker table tr td.today.disabled:hover.disabled:hover,
    .datepicker table tr td.today[disabled]:hover,
    .datepicker table tr td.today:hover[disabled]:hover,
    .datepicker table tr td.today.disabled[disabled]:hover,
    .datepicker table tr td.today.disabled:hover[disabled]:hover,
    fieldset[disabled] .datepicker table tr td.today:hover,
    fieldset[disabled] .datepicker table tr td.today:hover:hover,
    fieldset[disabled] .datepicker table tr td.today.disabled:hover,
    fieldset[disabled] .datepicker table tr td.today.disabled:hover:hover,
    .datepicker table tr td.today.disabled:focus,
    .datepicker table tr td.today:hover.disabled:focus,
    .datepicker table tr td.today.disabled.disabled:focus,
    .datepicker table tr td.today.disabled:hover.disabled:focus,
    .datepicker table tr td.today[disabled]:focus,
    .datepicker table tr td.today:hover[disabled]:focus,
    .datepicker table tr td.today.disabled[disabled]:focus,
    .datepicker table tr td.today.disabled:hover[disabled]:focus,
    fieldset[disabled] .datepicker table tr td.today:focus,
    fieldset[disabled] .datepicker table tr td.today:hover:focus,
    fieldset[disabled] .datepicker table tr td.today.disabled:focus,
    fieldset[disabled] .datepicker table tr td.today.disabled:hover:focus,
    .datepicker table tr td.today.disabled:active,
    .datepicker table tr td.today:hover.disabled:active,
    .datepicker table tr td.today.disabled.disabled:active,
    .datepicker table tr td.today.disabled:hover.disabled:active,
    .datepicker table tr td.today[disabled]:active,
    .datepicker table tr td.today:hover[disabled]:active,
    .datepicker table tr td.today.disabled[disabled]:active,
    .datepicker table tr td.today.disabled:hover[disabled]:active,
    fieldset[disabled] .datepicker table tr td.today:active,
    fieldset[disabled] .datepicker table tr td.today:hover:active,
    fieldset[disabled] .datepicker table tr td.today.disabled:active,
    fieldset[disabled] .datepicker table tr td.today.disabled:hover:active,
    .datepicker table tr td.today.disabled.active,
    .datepicker table tr td.today:hover.disabled.active,
    .datepicker table tr td.today.disabled.disabled.active,
    .datepicker table tr td.today.disabled:hover.disabled.active,
    .datepicker table tr td.today[disabled].active,
    .datepicker table tr td.today:hover[disabled].active,
    .datepicker table tr td.today.disabled[disabled].active,
    .datepicker table tr td.today.disabled:hover[disabled].active,
    fieldset[disabled] .datepicker table tr td.today.active,
    fieldset[disabled] .datepicker table tr td.today:hover.active,
    fieldset[disabled] .datepicker table tr td.today.disabled.active,
    fieldset[disabled] .datepicker table tr td.today.disabled:hover.active {
        background-color: #ffdb99;
        border-color: #ffb733
    }

    .datepicker table tr td.today:hover:hover {
        color: #000
    }

    .datepicker table tr td.today.active:hover {
        color: #fff
    }

    .datepicker table tr td.range,
    .datepicker table tr td.range:hover,
    .datepicker table tr td.range.disabled,
    .datepicker table tr td.range.disabled:hover {
        background: #eee;
        border-radius: 0
    }

    .datepicker table tr td.range.today,
    .datepicker table tr td.range.today:hover,
    .datepicker table tr td.range.today.disabled,
    .datepicker table tr td.range.today.disabled:hover {
        color: #000;
        background-color: #f7ca77;
        border-color: #f1a417;
        border-radius: 0
    }

    .datepicker table tr td.range.today:hover,
    .datepicker table tr td.range.today:hover:hover,
    .datepicker table tr td.range.today.disabled:hover,
    .datepicker table tr td.range.today.disabled:hover:hover,
    .datepicker table tr td.range.today:focus,
    .datepicker table tr td.range.today:hover:focus,
    .datepicker table tr td.range.today.disabled:focus,
    .datepicker table tr td.range.today.disabled:hover:focus,
    .datepicker table tr td.range.today:active,
    .datepicker table tr td.range.today:hover:active,
    .datepicker table tr td.range.today.disabled:active,
    .datepicker table tr td.range.today.disabled:hover:active,
    .datepicker table tr td.range.today.active,
    .datepicker table tr td.range.today:hover.active,
    .datepicker table tr td.range.today.disabled.active,
    .datepicker table tr td.range.today.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.range.today,
    .open .dropdown-toggle.datepicker table tr td.range.today:hover,
    .open .dropdown-toggle.datepicker table tr td.range.today.disabled,
    .open .dropdown-toggle.datepicker table tr td.range.today.disabled:hover {
        color: #000;
        background-color: #f4bb51;
        border-color: #bf800c
    }

    .datepicker table tr td.range.today:active,
    .datepicker table tr td.range.today:hover:active,
    .datepicker table tr td.range.today.disabled:active,
    .datepicker table tr td.range.today.disabled:hover:active,
    .datepicker table tr td.range.today.active,
    .datepicker table tr td.range.today:hover.active,
    .datepicker table tr td.range.today.disabled.active,
    .datepicker table tr td.range.today.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.range.today,
    .open .dropdown-toggle.datepicker table tr td.range.today:hover,
    .open .dropdown-toggle.datepicker table tr td.range.today.disabled,
    .open .dropdown-toggle.datepicker table tr td.range.today.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.range.today.disabled,
    .datepicker table tr td.range.today:hover.disabled,
    .datepicker table tr td.range.today.disabled.disabled,
    .datepicker table tr td.range.today.disabled:hover.disabled,
    .datepicker table tr td.range.today[disabled],
    .datepicker table tr td.range.today:hover[disabled],
    .datepicker table tr td.range.today.disabled[disabled],
    .datepicker table tr td.range.today.disabled:hover[disabled],
    fieldset[disabled] .datepicker table tr td.range.today,
    fieldset[disabled] .datepicker table tr td.range.today:hover,
    fieldset[disabled] .datepicker table tr td.range.today.disabled,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:hover,
    .datepicker table tr td.range.today.disabled:hover,
    .datepicker table tr td.range.today:hover.disabled:hover,
    .datepicker table tr td.range.today.disabled.disabled:hover,
    .datepicker table tr td.range.today.disabled:hover.disabled:hover,
    .datepicker table tr td.range.today[disabled]:hover,
    .datepicker table tr td.range.today:hover[disabled]:hover,
    .datepicker table tr td.range.today.disabled[disabled]:hover,
    .datepicker table tr td.range.today.disabled:hover[disabled]:hover,
    fieldset[disabled] .datepicker table tr td.range.today:hover,
    fieldset[disabled] .datepicker table tr td.range.today:hover:hover,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:hover,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:hover:hover,
    .datepicker table tr td.range.today.disabled:focus,
    .datepicker table tr td.range.today:hover.disabled:focus,
    .datepicker table tr td.range.today.disabled.disabled:focus,
    .datepicker table tr td.range.today.disabled:hover.disabled:focus,
    .datepicker table tr td.range.today[disabled]:focus,
    .datepicker table tr td.range.today:hover[disabled]:focus,
    .datepicker table tr td.range.today.disabled[disabled]:focus,
    .datepicker table tr td.range.today.disabled:hover[disabled]:focus,
    fieldset[disabled] .datepicker table tr td.range.today:focus,
    fieldset[disabled] .datepicker table tr td.range.today:hover:focus,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:focus,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:hover:focus,
    .datepicker table tr td.range.today.disabled:active,
    .datepicker table tr td.range.today:hover.disabled:active,
    .datepicker table tr td.range.today.disabled.disabled:active,
    .datepicker table tr td.range.today.disabled:hover.disabled:active,
    .datepicker table tr td.range.today[disabled]:active,
    .datepicker table tr td.range.today:hover[disabled]:active,
    .datepicker table tr td.range.today.disabled[disabled]:active,
    .datepicker table tr td.range.today.disabled:hover[disabled]:active,
    fieldset[disabled] .datepicker table tr td.range.today:active,
    fieldset[disabled] .datepicker table tr td.range.today:hover:active,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:active,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:hover:active,
    .datepicker table tr td.range.today.disabled.active,
    .datepicker table tr td.range.today:hover.disabled.active,
    .datepicker table tr td.range.today.disabled.disabled.active,
    .datepicker table tr td.range.today.disabled:hover.disabled.active,
    .datepicker table tr td.range.today[disabled].active,
    .datepicker table tr td.range.today:hover[disabled].active,
    .datepicker table tr td.range.today.disabled[disabled].active,
    .datepicker table tr td.range.today.disabled:hover[disabled].active,
    fieldset[disabled] .datepicker table tr td.range.today.active,
    fieldset[disabled] .datepicker table tr td.range.today:hover.active,
    fieldset[disabled] .datepicker table tr td.range.today.disabled.active,
    fieldset[disabled] .datepicker table tr td.range.today.disabled:hover.active {
        background-color: #f7ca77;
        border-color: #f1a417
    }

    .datepicker table tr td.selected,
    .datepicker table tr td.selected:hover,
    .datepicker table tr td.selected.disabled,
    .datepicker table tr td.selected.disabled:hover {
        color: #fff;
        background-color: #999;
        border-color: #555;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, .25)
    }

    .datepicker table tr td.selected:hover,
    .datepicker table tr td.selected:hover:hover,
    .datepicker table tr td.selected.disabled:hover,
    .datepicker table tr td.selected.disabled:hover:hover,
    .datepicker table tr td.selected:focus,
    .datepicker table tr td.selected:hover:focus,
    .datepicker table tr td.selected.disabled:focus,
    .datepicker table tr td.selected.disabled:hover:focus,
    .datepicker table tr td.selected:active,
    .datepicker table tr td.selected:hover:active,
    .datepicker table tr td.selected.disabled:active,
    .datepicker table tr td.selected.disabled:hover:active,
    .datepicker table tr td.selected.active,
    .datepicker table tr td.selected:hover.active,
    .datepicker table tr td.selected.disabled.active,
    .datepicker table tr td.selected.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.selected,
    .open .dropdown-toggle.datepicker table tr td.selected:hover,
    .open .dropdown-toggle.datepicker table tr td.selected.disabled,
    .open .dropdown-toggle.datepicker table tr td.selected.disabled:hover {
        color: #fff;
        background-color: #858585;
        border-color: #373737
    }

    .datepicker table tr td.selected:active,
    .datepicker table tr td.selected:hover:active,
    .datepicker table tr td.selected.disabled:active,
    .datepicker table tr td.selected.disabled:hover:active,
    .datepicker table tr td.selected.active,
    .datepicker table tr td.selected:hover.active,
    .datepicker table tr td.selected.disabled.active,
    .datepicker table tr td.selected.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.selected,
    .open .dropdown-toggle.datepicker table tr td.selected:hover,
    .open .dropdown-toggle.datepicker table tr td.selected.disabled,
    .open .dropdown-toggle.datepicker table tr td.selected.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.selected.disabled,
    .datepicker table tr td.selected:hover.disabled,
    .datepicker table tr td.selected.disabled.disabled,
    .datepicker table tr td.selected.disabled:hover.disabled,
    .datepicker table tr td.selected[disabled],
    .datepicker table tr td.selected:hover[disabled],
    .datepicker table tr td.selected.disabled[disabled],
    .datepicker table tr td.selected.disabled:hover[disabled],
    fieldset[disabled] .datepicker table tr td.selected,
    fieldset[disabled] .datepicker table tr td.selected:hover,
    fieldset[disabled] .datepicker table tr td.selected.disabled,
    fieldset[disabled] .datepicker table tr td.selected.disabled:hover,
    .datepicker table tr td.selected.disabled:hover,
    .datepicker table tr td.selected:hover.disabled:hover,
    .datepicker table tr td.selected.disabled.disabled:hover,
    .datepicker table tr td.selected.disabled:hover.disabled:hover,
    .datepicker table tr td.selected[disabled]:hover,
    .datepicker table tr td.selected:hover[disabled]:hover,
    .datepicker table tr td.selected.disabled[disabled]:hover,
    .datepicker table tr td.selected.disabled:hover[disabled]:hover,
    fieldset[disabled] .datepicker table tr td.selected:hover,
    fieldset[disabled] .datepicker table tr td.selected:hover:hover,
    fieldset[disabled] .datepicker table tr td.selected.disabled:hover,
    fieldset[disabled] .datepicker table tr td.selected.disabled:hover:hover,
    .datepicker table tr td.selected.disabled:focus,
    .datepicker table tr td.selected:hover.disabled:focus,
    .datepicker table tr td.selected.disabled.disabled:focus,
    .datepicker table tr td.selected.disabled:hover.disabled:focus,
    .datepicker table tr td.selected[disabled]:focus,
    .datepicker table tr td.selected:hover[disabled]:focus,
    .datepicker table tr td.selected.disabled[disabled]:focus,
    .datepicker table tr td.selected.disabled:hover[disabled]:focus,
    fieldset[disabled] .datepicker table tr td.selected:focus,
    fieldset[disabled] .datepicker table tr td.selected:hover:focus,
    fieldset[disabled] .datepicker table tr td.selected.disabled:focus,
    fieldset[disabled] .datepicker table tr td.selected.disabled:hover:focus,
    .datepicker table tr td.selected.disabled:active,
    .datepicker table tr td.selected:hover.disabled:active,
    .datepicker table tr td.selected.disabled.disabled:active,
    .datepicker table tr td.selected.disabled:hover.disabled:active,
    .datepicker table tr td.selected[disabled]:active,
    .datepicker table tr td.selected:hover[disabled]:active,
    .datepicker table tr td.selected.disabled[disabled]:active,
    .datepicker table tr td.selected.disabled:hover[disabled]:active,
    fieldset[disabled] .datepicker table tr td.selected:active,
    fieldset[disabled] .datepicker table tr td.selected:hover:active,
    fieldset[disabled] .datepicker table tr td.selected.disabled:active,
    fieldset[disabled] .datepicker table tr td.selected.disabled:hover:active,
    .datepicker table tr td.selected.disabled.active,
    .datepicker table tr td.selected:hover.disabled.active,
    .datepicker table tr td.selected.disabled.disabled.active,
    .datepicker table tr td.selected.disabled:hover.disabled.active,
    .datepicker table tr td.selected[disabled].active,
    .datepicker table tr td.selected:hover[disabled].active,
    .datepicker table tr td.selected.disabled[disabled].active,
    .datepicker table tr td.selected.disabled:hover[disabled].active,
    fieldset[disabled] .datepicker table tr td.selected.active,
    fieldset[disabled] .datepicker table tr td.selected:hover.active,
    fieldset[disabled] .datepicker table tr td.selected.disabled.active,
    fieldset[disabled] .datepicker table tr td.selected.disabled:hover.active {
        background-color: #999;
        border-color: #555
    }

    .datepicker table tr td.active,
    .datepicker table tr td.active:hover,
    .datepicker table tr td.active.disabled,
    .datepicker table tr td.active.disabled:hover {
        color: #fff;
        background-color: #428bca;
        border-color: #357ebd;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, .25)
    }

    .datepicker table tr td.active:hover,
    .datepicker table tr td.active:hover:hover,
    .datepicker table tr td.active.disabled:hover,
    .datepicker table tr td.active.disabled:hover:hover,
    .datepicker table tr td.active:focus,
    .datepicker table tr td.active:hover:focus,
    .datepicker table tr td.active.disabled:focus,
    .datepicker table tr td.active.disabled:hover:focus,
    .datepicker table tr td.active:active,
    .datepicker table tr td.active:hover:active,
    .datepicker table tr td.active.disabled:active,
    .datepicker table tr td.active.disabled:hover:active,
    .datepicker table tr td.active.active,
    .datepicker table tr td.active:hover.active,
    .datepicker table tr td.active.disabled.active,
    .datepicker table tr td.active.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.active,
    .open .dropdown-toggle.datepicker table tr td.active:hover,
    .open .dropdown-toggle.datepicker table tr td.active.disabled,
    .open .dropdown-toggle.datepicker table tr td.active.disabled:hover {
        color: #fff;
        background-color: #3276b1;
        border-color: #285e8e
    }

    .datepicker table tr td.active:active,
    .datepicker table tr td.active:hover:active,
    .datepicker table tr td.active.disabled:active,
    .datepicker table tr td.active.disabled:hover:active,
    .datepicker table tr td.active.active,
    .datepicker table tr td.active:hover.active,
    .datepicker table tr td.active.disabled.active,
    .datepicker table tr td.active.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td.active,
    .open .dropdown-toggle.datepicker table tr td.active:hover,
    .open .dropdown-toggle.datepicker table tr td.active.disabled,
    .open .dropdown-toggle.datepicker table tr td.active.disabled:hover {
        background-image: none
    }

    .datepicker table tr td.active.disabled,
    .datepicker table tr td.active:hover.disabled,
    .datepicker table tr td.active.disabled.disabled,
    .datepicker table tr td.active.disabled:hover.disabled,
    .datepicker table tr td.active[disabled],
    .datepicker table tr td.active:hover[disabled],
    .datepicker table tr td.active.disabled[disabled],
    .datepicker table tr td.active.disabled:hover[disabled],
    fieldset[disabled] .datepicker table tr td.active,
    fieldset[disabled] .datepicker table tr td.active:hover,
    fieldset[disabled] .datepicker table tr td.active.disabled,
    fieldset[disabled] .datepicker table tr td.active.disabled:hover,
    .datepicker table tr td.active.disabled:hover,
    .datepicker table tr td.active:hover.disabled:hover,
    .datepicker table tr td.active.disabled.disabled:hover,
    .datepicker table tr td.active.disabled:hover.disabled:hover,
    .datepicker table tr td.active[disabled]:hover,
    .datepicker table tr td.active:hover[disabled]:hover,
    .datepicker table tr td.active.disabled[disabled]:hover,
    .datepicker table tr td.active.disabled:hover[disabled]:hover,
    fieldset[disabled] .datepicker table tr td.active:hover,
    fieldset[disabled] .datepicker table tr td.active:hover:hover,
    fieldset[disabled] .datepicker table tr td.active.disabled:hover,
    fieldset[disabled] .datepicker table tr td.active.disabled:hover:hover,
    .datepicker table tr td.active.disabled:focus,
    .datepicker table tr td.active:hover.disabled:focus,
    .datepicker table tr td.active.disabled.disabled:focus,
    .datepicker table tr td.active.disabled:hover.disabled:focus,
    .datepicker table tr td.active[disabled]:focus,
    .datepicker table tr td.active:hover[disabled]:focus,
    .datepicker table tr td.active.disabled[disabled]:focus,
    .datepicker table tr td.active.disabled:hover[disabled]:focus,
    fieldset[disabled] .datepicker table tr td.active:focus,
    fieldset[disabled] .datepicker table tr td.active:hover:focus,
    fieldset[disabled] .datepicker table tr td.active.disabled:focus,
    fieldset[disabled] .datepicker table tr td.active.disabled:hover:focus,
    .datepicker table tr td.active.disabled:active,
    .datepicker table tr td.active:hover.disabled:active,
    .datepicker table tr td.active.disabled.disabled:active,
    .datepicker table tr td.active.disabled:hover.disabled:active,
    .datepicker table tr td.active[disabled]:active,
    .datepicker table tr td.active:hover[disabled]:active,
    .datepicker table tr td.active.disabled[disabled]:active,
    .datepicker table tr td.active.disabled:hover[disabled]:active,
    fieldset[disabled] .datepicker table tr td.active:active,
    fieldset[disabled] .datepicker table tr td.active:hover:active,
    fieldset[disabled] .datepicker table tr td.active.disabled:active,
    fieldset[disabled] .datepicker table tr td.active.disabled:hover:active,
    .datepicker table tr td.active.disabled.active,
    .datepicker table tr td.active:hover.disabled.active,
    .datepicker table tr td.active.disabled.disabled.active,
    .datepicker table tr td.active.disabled:hover.disabled.active,
    .datepicker table tr td.active[disabled].active,
    .datepicker table tr td.active:hover[disabled].active,
    .datepicker table tr td.active.disabled[disabled].active,
    .datepicker table tr td.active.disabled:hover[disabled].active,
    fieldset[disabled] .datepicker table tr td.active.active,
    fieldset[disabled] .datepicker table tr td.active:hover.active,
    fieldset[disabled] .datepicker table tr td.active.disabled.active,
    fieldset[disabled] .datepicker table tr td.active.disabled:hover.active {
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

    .datepicker table tr td span.disabled,
    .datepicker table tr td span.disabled:hover {
        background: 0 0;
        color: #999;
        cursor: default
    }

    .datepicker table tr td span.active,
    .datepicker table tr td span.active:hover,
    .datepicker table tr td span.active.disabled,
    .datepicker table tr td span.active.disabled:hover {
        color: #fff;
        background-color: #428bca;
        border-color: #357ebd;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, .25)
    }

    .datepicker table tr td span.active:hover,
    .datepicker table tr td span.active:hover:hover,
    .datepicker table tr td span.active.disabled:hover,
    .datepicker table tr td span.active.disabled:hover:hover,
    .datepicker table tr td span.active:focus,
    .datepicker table tr td span.active:hover:focus,
    .datepicker table tr td span.active.disabled:focus,
    .datepicker table tr td span.active.disabled:hover:focus,
    .datepicker table tr td span.active:active,
    .datepicker table tr td span.active:hover:active,
    .datepicker table tr td span.active.disabled:active,
    .datepicker table tr td span.active.disabled:hover:active,
    .datepicker table tr td span.active.active,
    .datepicker table tr td span.active:hover.active,
    .datepicker table tr td span.active.disabled.active,
    .datepicker table tr td span.active.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td span.active,
    .open .dropdown-toggle.datepicker table tr td span.active:hover,
    .open .dropdown-toggle.datepicker table tr td span.active.disabled,
    .open .dropdown-toggle.datepicker table tr td span.active.disabled:hover {
        color: #fff;
        background-color: #3276b1;
        border-color: #285e8e
    }

    .datepicker table tr td span.active:active,
    .datepicker table tr td span.active:hover:active,
    .datepicker table tr td span.active.disabled:active,
    .datepicker table tr td span.active.disabled:hover:active,
    .datepicker table tr td span.active.active,
    .datepicker table tr td span.active:hover.active,
    .datepicker table tr td span.active.disabled.active,
    .datepicker table tr td span.active.disabled:hover.active,
    .open .dropdown-toggle.datepicker table tr td span.active,
    .open .dropdown-toggle.datepicker table tr td span.active:hover,
    .open .dropdown-toggle.datepicker table tr td span.active.disabled,
    .open .dropdown-toggle.datepicker table tr td span.active.disabled:hover {
        background-image: none
    }

    .datepicker table tr td span.active.disabled,
    .datepicker table tr td span.active:hover.disabled,
    .datepicker table tr td span.active.disabled.disabled,
    .datepicker table tr td span.active.disabled:hover.disabled,
    .datepicker table tr td span.active[disabled],
    .datepicker table tr td span.active:hover[disabled],
    .datepicker table tr td span.active.disabled[disabled],
    .datepicker table tr td span.active.disabled:hover[disabled],
    fieldset[disabled] .datepicker table tr td span.active,
    fieldset[disabled] .datepicker table tr td span.active:hover,
    fieldset[disabled] .datepicker table tr td span.active.disabled,
    fieldset[disabled] .datepicker table tr td span.active.disabled:hover,
    .datepicker table tr td span.active.disabled:hover,
    .datepicker table tr td span.active:hover.disabled:hover,
    .datepicker table tr td span.active.disabled.disabled:hover,
    .datepicker table tr td span.active.disabled:hover.disabled:hover,
    .datepicker table tr td span.active[disabled]:hover,
    .datepicker table tr td span.active:hover[disabled]:hover,
    .datepicker table tr td span.active.disabled[disabled]:hover,
    .datepicker table tr td span.active.disabled:hover[disabled]:hover,
    fieldset[disabled] .datepicker table tr td span.active:hover,
    fieldset[disabled] .datepicker table tr td span.active:hover:hover,
    fieldset[disabled] .datepicker table tr td span.active.disabled:hover,
    fieldset[disabled] .datepicker table tr td span.active.disabled:hover:hover,
    .datepicker table tr td span.active.disabled:focus,
    .datepicker table tr td span.active:hover.disabled:focus,
    .datepicker table tr td span.active.disabled.disabled:focus,
    .datepicker table tr td span.active.disabled:hover.disabled:focus,
    .datepicker table tr td span.active[disabled]:focus,
    .datepicker table tr td span.active:hover[disabled]:focus,
    .datepicker table tr td span.active.disabled[disabled]:focus,
    .datepicker table tr td span.active.disabled:hover[disabled]:focus,
    fieldset[disabled] .datepicker table tr td span.active:focus,
    fieldset[disabled] .datepicker table tr td span.active:hover:focus,
    fieldset[disabled] .datepicker table tr td span.active.disabled:focus,
    fieldset[disabled] .datepicker table tr td span.active.disabled:hover:focus,
    .datepicker table tr td span.active.disabled:active,
    .datepicker table tr td span.active:hover.disabled:active,
    .datepicker table tr td span.active.disabled.disabled:active,
    .datepicker table tr td span.active.disabled:hover.disabled:active,
    .datepicker table tr td span.active[disabled]:active,
    .datepicker table tr td span.active:hover[disabled]:active,
    .datepicker table tr td span.active.disabled[disabled]:active,
    .datepicker table tr td span.active.disabled:hover[disabled]:active,
    fieldset[disabled] .datepicker table tr td span.active:active,
    fieldset[disabled] .datepicker table tr td span.active:hover:active,
    fieldset[disabled] .datepicker table tr td span.active.disabled:active,
    fieldset[disabled] .datepicker table tr td span.active.disabled:hover:active,
    .datepicker table tr td span.active.disabled.active,
    .datepicker table tr td span.active:hover.disabled.active,
    .datepicker table tr td span.active.disabled.disabled.active,
    .datepicker table tr td span.active.disabled:hover.disabled.active,
    .datepicker table tr td span.active[disabled].active,
    .datepicker table tr td span.active:hover[disabled].active,
    .datepicker table tr td span.active.disabled[disabled].active,
    .datepicker table tr td span.active.disabled:hover[disabled].active,
    fieldset[disabled] .datepicker table tr td span.active.active,
    fieldset[disabled] .datepicker table tr td span.active:hover.active,
    fieldset[disabled] .datepicker table tr td span.active.disabled.active,
    fieldset[disabled] .datepicker table tr td span.active.disabled:hover.active {
        background-color: #428bca;
        border-color: #357ebd
    }

    .datepicker table tr td span.old,
    .datepicker table tr td span.new {
        color: #999
    }

    .datepicker .datepicker-switch {
        width: 145px
    }

    .datepicker thead tr:first-child th,
    .datepicker tfoot tr th {
        cursor: pointer
    }

    .datepicker thead tr:first-child th:hover,
    .datepicker tfoot tr th:hover {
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

    a.btn {
        margin-right: 5px;
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Stock Management</h1>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-3">

                <div class="col-md-4">
                    <label for="product_filter">Filter by Product</label>
                    <select id="product_filter" name="product_filter" class="form-control select2">
                        <option value="">All Products</option>

                        <?php
                        foreach ($client_products as $cp) {

                            echo '<option value=' . $cp->id . '>' . $cp->client_code . "-" . $cp->product_code . "-" . $cp->name . ' ' . $cp->strength . $cp->short_name . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="status_filter">Filter by Status</label>
                    <select id="status_filter" name="status_filter" class="form-control select2">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= $status->id ?>"><?= $status->name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <?php
                    if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                        <br />
                        <a href="<?php echo site_url(); ?>/ProductStock/add_stock" class="btn btn-primary">Add In Stock</a>
                        <a href="<?php echo site_url(); ?>/ProductStock/remove_stock" class="btn btn-danger">Add Out Stock</a>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="box">
            <div class="box-body">
                <table id="grouped_stock_table" class="table table-bordered table-striped nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Ref. No</th>
                            <th>Status</th>
                            <th>Client</th>
                            <th>Product</th>
                            <th>Batch<br />No</th>
                            <th>Expiry<br />As Per<br />Pack</th>
                            <th>Expiry<br />Date</th>
                            <th>Total Number<br />of Boxes</th>
                            <th>No of<br />Unit/Box</th>

                            <th>Total<br />Units</th>
                            <th>Total<br />Available<br />Units</th>
                            <th>Boxes<br />Per Pallet</th>
                            <th>Total<br />Pallets</th>

                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Action</th>
                            <th>Ref. No</th>
                            <th>Status</th>
                            <th>Client</th>
                            <th>Product</th>
                            <th>Batch<br />No</th>
                            <th>Expiry<br />As Per<br />Pack</th>
                            <th>Expiry<br />Date</th>
                            <th>Total Number <br />of Boxes</th>
                            <th>No of<br />Unit/Box</th>

                            <th>Total<br />Units</th>
                            <th>Total<br />Available<br />Units</th>
                            <th>Boxes<br />Per Pallet</th>
                            <th>Total<br />Pallets</th>

                            <th>Created By</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </section>
</div>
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

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2();

        $(document).on('click', '.print_unit_label', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            var locationRedirect = $(this).attr('href');

            $.ajax({
                type: "POST",
                dataType: 'JSON',
                url: site_url + "/ProductStock/print_unit_label",
                data: {
                    'id': id,
                },
                success: function(response) {
                    if (response.success) {
                        swal({
                            title: "Unit Label Printing",
                            text: "Unit Label Printing",
                            type: "success",
                            showConfirmButton: true
                        }, function() {
                            // currLoc = $(location).attr('href');

                            window.open(locationRedirect, '_blank');
                            location.reload();
                        });
                    } else {
                        swal({
                            title: "Unit Label not Printed",
                            text: "An error occurred while printing Unit label.",
                            type: "warning",
                            showConfirmButton: true
                        }, function() {
                            location.reload();
                        });
                    }

                }
            });
        });

        $(document).on('click', '.print_pallet_label', function(e) {
            e.preventDefault();
            $(this).attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var locationRedirect = $(this).attr('href');
            $.ajax({
                type: "POST",
                dataType: 'JSON',
                url: site_url + "/ProductStock/print_pallet_label",
                data: {
                    'id': id,
                },
                success: function(response) {
                    if (response.success) {
                        swal({
                            title: "Pallet Label Printing",
                            text: "Pallet Label Printing",
                            type: "success",
                            showConfirmButton: true
                        }, function() {
                            window.open(locationRedirect, '_blank');
                            location.reload();
                        });
                    } else {
                        swal({
                            title: "Pallet Label not Printed",
                            text: "An error occurred while printing pallet label.",
                            type: "warning",
                            showConfirmButton: true
                        }, function() {
                            location.reload();
                        });
                    }

                }
            });
        });

        $(document).on('click', '.quarantine_stock', function(e) {
            e.preventDefault();
            $(this).attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            swal({
                title: "Are you sure?",
                text: "You want to Quarantine Stock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/quarantine_stock",
                    data: {
                        'id': id,
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: "Stock Quarantined",
                                text: "Stock Quarantined successfully",
                                type: "success",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "Stock Not Quarantined",
                                text: "An error occurred while changing stock status to Quarantined.",
                                type: "warning",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        }

                    }
                });

            });
        });



        $(document).on('click', '.quarantine_stock', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            swal({
                title: "Are you sure?",
                text: "You want to Quarantine Stock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/quarantine_stock",
                    data: {
                        'id': id,
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: "Stock Quarantined",
                                text: "Stock Quarantined successfully",
                                type: "success",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "Stock Not Quarantined",
                                text: "An error occurred while changing stock status to Quarantined.",
                                type: "warning",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        }

                    }
                });

            });
        });

        $(document).on('click', '.approve_stock', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            swal({
                title: "Are you sure?",
                text: "You want to Approve Stock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/approve_stock",
                    data: {
                        'id': id,
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: "Stock Approved",
                                text: "Stock Approved successfully",
                                type: "success",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "Stock Not Approved",
                                text: "An error occurred while changing stock status to Approved.",
                                type: "warning",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        }

                    }
                });

            });
        });

        $(document).on('click', '.reject_stock', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            swal({
                title: "Are you sure?",
                text: "You want to Reject Stock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/reject_stock",
                    data: {
                        'id': id,
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: "Stock Rejected",
                                text: "Stock Rejected successfully",
                                type: "success",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "Stock Not Rejected",
                                text: "An error occurred while changing stock status to Rejected.",
                                type: "warning",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        }

                    }
                });

            });
        });

        $(document).on('click', '.recall_stock', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            swal({
                title: "Are you sure?",
                text: "You want to Recall Stock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/recall_stock",
                    data: {
                        'id': id,
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: "Stock Recalled",
                                text: "Stock Recalled successfully",
                                type: "success",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "Stock Not Recalled",
                                text: "An error occurred while changing stock status to Recalled.",
                                type: "warning",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        }

                    }
                });

            });
        });

        $(document).on('click', '.release_stock', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            swal({
                title: "Are you sure?",
                text: "You want to Release Stock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/release_stock",
                    data: {
                        'id': id,
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: "Stock Released",
                                text: "Stock Released successfully",
                                type: "success",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "Stock Not Released",
                                text: "An error occurred while changing stock status to Released.",
                                type: "warning",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        }

                    }
                });

            });
        });

        $(document).on('click', '.ship_stock', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            swal({
                title: "Are you sure?",
                text: "You want to Ship Stock?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes send it!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: site_url + "/ProductStock/ship_stock",
                    data: {
                        'id': id,
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: "Stock Shipped",
                                text: "Stock Shipped successfully",
                                type: "success",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "Stock Not Shipped",
                                text: "An error occurred while changing stock status to Shipped.",
                                type: "warning",
                                showConfirmButton: true
                            }, function() {
                                location.reload();
                            });
                        }

                    }
                });

            });
        });


        // Initialize DataTable with server-side processing
        var table = "";

        function getAjaxData() {
            table = $('#grouped_stock_table').DataTable({
                "bProcessing": true,
                "processing": true,
                "bServerSide": true,
                "deferRender": true,
                'bDestroy': true,
                "bInfo": true,
                "bJQueryUI": true,
                "sServerMethod": "POST",
                "sAjaxSource": site_url + "ProductStock/getAjaxTable",
                "fnServerData": function(sSource, aoData, fnCallback, oSettings) {
                    oSettings.jqXHR = $.ajax({
                        "dataType": 'json',
                        "type": "POST",
                        "url": sSource,
                        "data": aoData,
                        "success": fnCallback
                    });
                },
                "fnPreDrawCallback": function() {
                    $('#fade-wrapper').fadeIn();
                },
                "fnDrawCallback": function(oSettings) {
                    total_rows = (oSettings._iRecordsTotal);
                    $('#fade-wrapper').fadeOut();
                },
                "fnServerParams": function(aoData) {
                    //                alert('')
                    aoData.push({
                        "name": "product_id",
                        "value": $('#product_filter').val()
                    });
                    aoData.push({
                        "name": "status_id",
                        "value": $('#status_filter').val()
                    });
                },
                "iDisplayLength": 10,
                "aLengthMenu": [
                    [10, 25, 50, 100, 200, -1],
                    [10, 25, 50, 100, 200, "All"]
                ],
                "aoColumnDefs": [{
                        "bSortable": false,
                        "aTargets": [0]
                    },
                    {
                        "bSearchable": false,
                        "aTargets": [0, 8, 9, 10, 11, 12, 13]
                    }
                ],
                columns: [{
                        data: 'action',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'stock_reference_no'
                    },
                    {
                        data: 'status_name'
                    },
                    {
                        data: 'client_name'
                    },
                    {
                        data: 'product_name'
                    },
                    {
                        data: 'batch_no'
                    },
                    {
                        data: 'actual_expiry'
                    },
                    {
                        data: 'expiry_date'
                    },
                    {
                        data: 'total_no_of_boxes'
                    },
                    {
                        data: 'no_unit_per_box'
                    },

                    {
                        data: 'total_units'
                    },
                    {
                        data: 'total_available_units'
                    },
                    {
                        data: 'boxes_per_pallet'
                    },
                    {
                        data: 'total_pallets'
                    },

                    {
                        data: 'created_by'
                    }
                ],
                "language": [{
                    "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
                }],
                "scrollX": 2100,
                dom: 'lBfrtip',
                buttons: [{
                        extend: 'copy',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        }
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]

                        }
                    }
                ]
            });

        }
        getAjaxData();
        // Redraw the table on filter change
        $('#product_filter, #status_filter').change(function() {
            table.ajax.reload();
            // getAjaxData();
        });


    });
</script>