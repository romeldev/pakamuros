<template>
    <v-card outlined>
        <v-card-text>
            {{ atencionTxt }}
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: { type: Object, default: () => {} },
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'SERVICIO',
        }
    },

    computed: {
        atencionTxt() {
            if( this.atencion!=null && Object.keys(this.atencion).length > 0){
                const parts = [
                    'F.Ingr: '+this.$moment(this.atencion.FechaIngreso).format('DD/MM/YYYY'),
                    // this.atencion.TipoServicio,
                    `(${this.atencion.IdCuenta}: ${this.atencion.EstadoCuenta})`,
                    this.atencion.ServicioIngreso,
                    `IFFA: ${this.atencion.TipoFinanciamiento}`,
                ]

                return parts.join(' - ')
            }
            return 'ATENCION';
        },
    }
}
</script>

<style>

</style>
