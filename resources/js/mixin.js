import Vue from "vue"

const mixin = {
    methods: {


        $hasRol(value) {
            //verficar si value es un numero entero
            if (Number.isInteger(value)) {
                return this.$store.getters['GET_ROLES'].map(x => x.IdRol).includes(value)
            }else {
                return this.$store.getters['GET_ROLES'].map(x => x.Nombre).includes(value)
            }
        },

        $canItem(clave, accion) {
            const permisos = this.$store.getters['GET_ITEMS']
            var success = false;
            for (var i = 0; i < permisos.length; i++) {
                const permiso = permisos[i]
                // console.log({
                //     clave: clave,
                //     accion: accion,
                //     activado: permiso[accion]
                // })

                if (permiso.ClaveItem === clave && (accion && permiso[accion]==true)) {
                    success = true;
                    break;
                }
            }
            return success;
        },

        $beforeDate(value) {
            let fechaAnterior = this.$moment()
            let fechaLimite = this.$moment(value)
            let diff = fechaLimite.diff(fechaAnterior, 'minutes')
            // console.log('diff', diff)
            return diff >=0
        },


        $user() {
            return this.$store.getters['GET_USER']
        },

        $saludar(value) {
            console.log('hola ' + value)
        },

        $datediff(fecha1, fecha2=null, format='days'){
            if(fecha2==null){
                fecha2 = this.$moment()
            }
            return this.$moment(fecha2).diff(fecha1, format)
        },

        $isIcon(value) {
            let parts = value.split('-');
            if(parts.length && parts[0]=='mdi') {
                return true;
            }else {
                return false;
            }
        },

        $isImgIcon(value) {
            let parts = value.split('-');
            if(parts.length && parts[0]=='img') {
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

        $gifIcon(value) {
            let parts = value.split('-');
            if(parts.length>1) parts.shift();
            return `/img/icon/${parts.join('-')}.gif`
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
        },


        loadQueryFilter(filters, insertByMatch = true, callback) {
            let query = {...this.$route.query}.formatQuery();
            if (insertByMatch){
                filters.fillMatch(query);
            }else{
                filters = {...filters, ...query};
            }
            if (callback) callback();
        },
    }
}

Vue.mixin(mixin)
