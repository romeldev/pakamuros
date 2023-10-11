const events_files = require.context('@/routes/events', true, /\.js$/i)
let events = new Array();
events_files.keys().forEach(function (e) {
    if (!e.endsWith('/index.js')) {
        events.push(...events_files(e).default);
    }
});
export default events;
