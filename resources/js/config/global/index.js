
const files = require.context('./modules/', true, /\.json$/i)
let config = new Object();
files.keys().forEach(function (e) {
    let key = e.split('/').pop().split('.')[0];
    if (key === 'default') {
        config = { ...config, ...files(e) };
    } else {
        config[key] = files(e);
    }
});
export default config;
