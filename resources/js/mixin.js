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

        async $play(value='default') {
            return new Promise((resolve, reject) => {
                var audio = new Audio(`/media/sounds/${value}.mp3`)

                audio.addEventListener('ended', () => {
                    resolve();
                });
                audio.play().catch(error => {
                    reject(error);
                });
            });
        }
    }
}

Vue.mixin(mixin)
