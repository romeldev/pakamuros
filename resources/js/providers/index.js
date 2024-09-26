let providers = new Object();
const req = require.context('./', true, /\.js$/);
req.keys().forEach(file => {
    const filename = file.replace(/(\.\/|\.js)/g, '')
    if (filename != 'index') {
        if (req(file).default) {
            providers[filename.toUpperCase()] = req(file).default
        } else {
            providers[filename.toUpperCase()] = req(file)
        }
    }
})

export default () => {
    return { ...providers }
};
