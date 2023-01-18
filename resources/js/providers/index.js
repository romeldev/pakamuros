let providers = new Object();
const req = require.context('./', true, /\.js$/);
req.keys().forEach(file => {
    const filename = file.replace(/(\.\/|\.js)/g, '')
    if (filename != 'index') {
        providers[filename.toUpperCase()] = req(file).default
    }
})

export default () => {
    return { ...providers }
};
