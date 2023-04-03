import Vue from "vue"

const mixin = {
    methods: {
        $saludar(value) {
            console.log('hola ' + value)
        },

        $isIcon(value) {
            let parts = value.split('-');

            if(parts.length && parts[0]=='mdi') {
                return true;
            }else {
                return false;
            }
        },

        $imgIcon(value) {
            let parts = value.split('-');

            if(parts.length>1) parts.shift();

            return `/img/icon/${parts.join('-')}.png`
        },

        $pay(value) {
            console.log('play song', value)
        }
    }
}

Vue.mixin(mixin)
