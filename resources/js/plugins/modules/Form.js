import BaseForm from 'vform'
class Form extends BaseForm {
    constructor(data = {}) {
        super(data)
    }

    startProcessing() {
        super.startProcessing()
        this.progress = 0
    }

    finishProcessing() {
        super.finishProcessing()
        this.progress = null
    }

    failProcessing() {
        this.progress = null
    }

    clear() {
        super.clear()
        this.progress = null
    }

    innerAssignForm(needle) {
        var that = Object.assign({}, this.data());
        var clone = Object.assign({}, needle);
        that.inner_assign(clone);
        super.fill(that);
    }

    fillMatch(value, ignoreVoid = false) {
        for (let key in this.data()) {
            if (this.hasOwnProperty(key)
                && value.hasOwnProperty(key)
                && (ignoreVoid ? (value[key] !== null && value[key] !== undefined) : true)
            ) {
                this[key] = value[key]
            }
        }
    }

    fillInnerJoin(needle) {
        var that = Object.assign({}, this.data());
        var clone = Object.assign({}, needle);
        that.inner_assign(clone);
        super.fill(that);
    }

    fillForce(needle) {
        var needle_keys = Object.keys(needle);
        var target_keys = Object.keys(this);
        target_keys.forEach(target_k => {
            var new_target_key = target_k.replace('_', '').toLowerCase();
            needle_keys.forEach(needle_k => {
                var new_needle_key = needle_k.replace('_', '').toLowerCase();
                if (new_target_key === new_needle_key) {
                    this[target_k] = needle[needle_k]
                }
            });
        });
        return this
    }

    async req(url, action, config) {
        return this.submit('post', url, config, action);
    }

    async submit(method, url, config = {}, action = null) {

        const newConfig = config

        const data = method === 'get'
            ? { params: this.data }
            : this.data();

        let newUrl = url;
        if (data.id != null && (action === 'edit' || action === 'delete')) {
            newUrl += `/${data.id}`;
            data._method = action === 'edit' ? 'PUT' : 'DELETE';
        }

        return new Promise((resolve, reject) => {
            this.startProcessing();

            window.axios.request({
                url: this.route(newUrl), method, data, ...newConfig,
            })
                .then(response => {
                    this.finishProcessing();
                    resolve(response);
                })
                .catch(error => {
                    this.busy = false;
                    this.failProcessing()
                    if (error.response && error.response.status === 422) {
                        this.errors.set(this.extractErrors(error.response));
                    }
                    if (error.response && error.response.status === 401) {
                        window.location.href = window.location.href;
                    }
                    if (error.response && error.response.status === 419) {
                        window.location.href = window.location.href;
                    }
                    reject(error);
                });
        });
    }
}

Form.ignore.push('progress');
window.Form = Form;

export default Form;
