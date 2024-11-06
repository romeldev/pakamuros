<template>
    <v-dialog
        v-model="dialog"
        scrollable width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex text-center">
                        <!--v-icon left>{{icon}}</v-icon-->
                        <span class="mt-1">{{ title }}</span>
                        <v-chip
                            class="ma-2"
                            color="primary"
                            small
                            >
                            {{ cuenta }}
                        </v-chip>
                        <v-spacer></v-spacer>
                        <v-btn icon @click="close()" tabindex="-1">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
                
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" class="d-flex align-center justify-center">
                        Paciente: {{ paciente }} 
                    </v-col>
                </v-row>

                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    :items-per-page="5"
                    mobile-breakpoint="0"
                >
                    <!--template v-slot:[`item.FechaNacimiento`]="{ item }" >
                        {{  item.FechaNacimiento? $moment(item.FechaNacimiento).format('DD/MM/YYYY'): null }}
                    </template-->
                </v-data-table>

            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'PROCEDIMIENTOS DE ATENCIÓN VINCULADA',
            apiResource: '/externa/receta-vinculada',
            dialog: false,

            form: new Form({
                BuscarTexto: null,
            }),

            loading: false,
            items: [],
            paciente: null,
            cuenta: null,

            headers: [
                { text: 'Procedimiento', value: 'Producto' },
                { text: 'Dx', value: 'Diagnostico' },
            ],


        }
    },

    mounted(){
        //console.log('programacion::'+this.programacion);
    },

    methods: {

        async open(data) {
            //await this.getData(IdReceta, IdPaciente)
            this.items = data.Detalle
            this.paciente = data.Paciente
            this.cuenta = data.Cuenta
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        async close() {
   
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
        },

    }
}
</script>

<style scoped>
.input-prepend >>> .v-input__prepend-outer {
    margin-top: 0px !important;
}
</style>
