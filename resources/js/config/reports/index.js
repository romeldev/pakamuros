const files = require.context('./modules/', true, /\.js$/i)
let dataset = new Array();
files.keys().forEach(function (e) { dataset.push(files(e).default) });

export const reportOptions = dataset;
