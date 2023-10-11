// http://s4l1h.github.io/vue-toastr/global_options.html#overwrite-default-options-within-application
import { Toast } from 'bootstrap';
import Vue from 'vue'
// import plugin
import VueToastr from "vue-toastr";
// use plugin
Vue.use(VueToastr, {
    /* OverWrite Plugin Options if you need */
    defaultTimeout: 2000,
    defaultProgressBar: false,
    defaultPosition: "toast-bottom-right",
    defaultStyle: {
        // "font-family": "Arial, Helvetica, sans-serif"
        'font-family': 'Roboto,sans-serif'
    },
});

const plugin = {
    install(Vue, options) {
        Vue.mixin({
            methods: {
                $toast(type = null, message = null, newConfig = {}) {

                    let config = {
                        timeout: 2000,
                        name: "", // this is give you ability to use removeByName method
                        title: "", // Toast Title
                        msg: "", // Toast Message
                        clickClose: false, // Click Close Disable
                        //progressBarValue: 50, // Manually update progress bar value later; null (not 0) is default
                        position: "toast-bottom-right", // Toast Position.
                        type: "error", // Toast type,
                        preventDuplicates: true, //Default is false,
                        // style: { backgroundColor: "blue", width: "150px" } // bind inline style to toast  (check [Vue doc](https://vuejs.org/v2/guide/class-and-style.html#Binding-Inline-Styles) for more examples)
                    }

                    config.type = type
                    config.msg = message
                    Object.assign(config, newConfig)
                    this.$toastr.Add(config);
                    return

                    switch (type) {
                        case 'success':
                            this.$toastr.s(message, config)
                            break;
                        case 'info':
                            this.$toastr.w(message, config)
                            break;
                        case 'warning':
                            this.$toastr.w(message, config)
                            break;
                        case 'error':
                            this.$toastr.e(message, config)
                            break;
                    }
                },

                $toast2(type = null, message = null, newConfig = {}) {
                    let mssg = this.htt_mssg(message)
                    this.$toast(type, mssg, newConfig)
                },

                htt_mssg(message) {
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
                },
            }
        })
    },
};

Vue.use(plugin)
