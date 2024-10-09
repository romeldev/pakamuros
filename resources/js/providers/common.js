export function http_msg(message) {
    if (typeof message === 'object') {
        if (message.hasOwnProperty('response') && message.response.hasOwnProperty('data')
            && message.response.data.hasOwnProperty('message')) {
            return message.response.data.message;
        }
        if (message.hasOwnProperty('response') && message.response.hasOwnProperty('data')) {
            return message.response.data;
        }
        if (message.hasOwnProperty('message')) {
            return message.message;
        }
        if (message.hasOwnProperty('error')) {
            return message.error;
        }
    }
    return message;
}
