const files = require.context('./customs/', true, /\.js$/i)
let customs = new Array();
files.keys().forEach(function (e) { customs.push(...files(e).default) });
export default customs;
