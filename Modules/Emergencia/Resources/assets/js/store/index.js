let modules = new Object();
const req = require.context('./', true, /\.js$/);
req.keys().forEach(file => {
    const filename = file.replace(/(\.\/|\.js)/g, '')
    if(filename!='index'){
        modules[filename] = req(file).default
    }
})

export const emergencia = {
    namespaced: true,
    modules
};
