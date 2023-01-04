const mix = require('laravel-mix');
const glob = require('glob');

// ******************************************************************************
// IN-House JS
// ******************************************************************************
let jsFile = [];
(glob.sync('resources/custom/js/*.js') || []).forEach(file => { jsFile.push(file); });
mix.scripts(jsFile,'public/custom/js/main_app.js');
mix.scripts('resources/custom/js/in_house/admin/employee/index_employee.js','public/custom/js/in_house/admin/employee/index_employee.js');
mix.scripts('resources/custom/js/in_house/admin/employee/form_entry_employee.js','public/custom/js/in_house/admin/employee/form_entry_employee.js');

// ******************************************************************************
// (End Of) => IN-House JS
// ******************************************************************************

// ******************************************************************************
// IN-House CSS
// ******************************************************************************
let cssFile = [];
(glob.sync('resources/custom/css/*.css') || []).forEach(file => { cssFile.push(file); });
mix.scripts(cssFile,'public/custom/css/main_app.css');
// ******************************************************************************
// (End Of) => IN-House CSS
// ******************************************************************************
