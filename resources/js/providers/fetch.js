export default {
    FETCH_TO_COMMON: async (url, service, params = {}) => {
        return axios.get(url, { params: { service: service, ...params } });
    }
}
