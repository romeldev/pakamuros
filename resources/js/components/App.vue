<template>
    <v-app id="inspire">
        <router-view />
        <!-- <HamsterLoader ref="loaded"></HamsterLoader> -->
        <confirm-dialog ref="confirmDialog" />
    </v-app>
</template>

<script>
export default {
    name: "App",
    props: ["user", "roles", "items", "groups", "cargos", "specials", "reportes", "env", "maestras", "config"],
    data() {
        return {

        }
    },

    mounted() {
        this.$store.commit("SET_AUTH", true);
        this.$store.commit("SET_USER", this.user);
        this.$store.commit("SET_ROLES", this.roles);
        this.$store.commit("SET_CARGOS", this.cargos);
        this.$store.commit("SET_ITEMS", this.items);
        this.$store.commit("SET_GROUPS", this.groups);
        this.$store.commit("SET_SPECIAL_PERMISSIONS", this.specials);
        this.$store.commit("SET_REPORT_PERMISSIONS", this.reportes);
        this.$store.commit("SET_ENV_LARAVEL", this.env);
        this.$store.commit("system/SET_CONFIG", this.config);
        this.$store.commit('printer/SET_PRINTER_SERVER_URL', this.config.PrinterServerUrl)
        this.$store.dispatch("DISPATCH_LOGS"); 
        this.$registerConfirmDialog(this.$refs.confirmDialog);/*
    var a = performance.now();
    var result = [1, 2, 3, 4, 5, 6, 7, 8].divides();
    var b = performance.now();
    console.log("It took " + (b - a) + " ms.");*/

        this.setStoreMaestras()


    },
    // mounted() {
    //     window.addEventListener('beforeunload', () => (this.$refs.loaded.run()));
    // },
    // beforeDestroy() {
    //     window.removeEventListener('beforeunload', () => (this.$refs.loaded.run()));
    // },

    methods: {
        setStoreMaestras() {
            console.log('size maestras: ', this.memorySizeOf(this.maestras))
            this.$store.commit("repo/maestras/SET_DATA", this.maestras);

            this.$store.commit("printer/SET_PRINTERS", this.maestras.printers);

        },

        memorySizeOf(obj) {
            this.bytes = 0;
            return this.formatByteSize(this.sizeOf(obj));
        },

        sizeOf(obj) {
            if (obj !== null && obj !== undefined) {
                switch (typeof obj) {
                    case 'number':
                        this.bytes += 8;
                        break;
                    case 'string':
                        this.bytes += obj.length * 2;
                        break;
                    case 'boolean':
                        this.bytes += 4;
                        break;
                    case 'object':
                        var objClass = Object.prototype.toString.call(obj).slice(8, -1);
                        if (objClass === 'Object' || objClass === 'Array') {
                            for (var key in obj) {
                                if (!obj.hasOwnProperty(key)) continue;
                                this.sizeOf(obj[key]);
                            }
                        } else this.bytes += obj.toString().length * 2;
                        break;
                }
            }
            return this.bytes;
        },

        formatByteSize(bytes) {
            if (bytes < 1024) return bytes + " this.bytes";
            else if (bytes < 1048576) return (bytes / 1024).toFixed(3) + " KiB";
            else if (bytes < 1073741824) return (bytes / 1048576).toFixed(3) + " MiB";
            else return (bytes / 1073741824).toFixed(3) + " GiB";
        },
    }
};
</script>
