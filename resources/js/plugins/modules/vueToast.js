// http://s4l1h.github.io/vue-toastr/global_options.html#overwrite-default-options-within-application
import { Toast } from 'bootstrap';
import Vue from 'vue'
// import plugin
import VueToastr from "vue-toastr";
// use plugin
Vue.use(VueToastr, {
    /* OverWrite Plugin Options if you need */
    defaultTimeout : 2000,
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
                $toast(type=null, message=null, config={}) {
                    console.log('aki')
                    switch(type) {
                        case 'success':
                            this.$toastr.s(message)
                            break;
                        case 'info':
                            this.$toastr.w(message)
                            break;
                        case 'warning':
                            this.$toastr.w(message)
                            break;
                        case 'error':
                            this.$toastr.e(message)
                            break;
                    }
                }
            }
        })
    },
};

Vue.use(plugin)