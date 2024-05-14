<template>
    <v-card outlined class="ma-3">
        <v-card-subtitle class="d-flex py-1">
            <span style="padding-top: 8px;">
                {{ title }}
            </span>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-data-table
                :headers="headers"
                :items="items"
                :loading="loading"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.Paciente`]="{ item }" >
                    {{ item.Paciente | capitalize }}
                </template>

                <template v-slot:[`item.Servicio`]="{ item }" >
                    {{ item.Servicio | capitalize }}
                </template>

                <template v-slot:[`item.Medico`]="{ item }" >
                    {{ item.Medico | capitalize }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small dark
                        :color="item.Estado.Color"
                    >{{item.Estado.Descripcion}}</v-chip>
                </template>
        
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon
                        @click="clickCrud('create', item.IdAtencion)"
                        :disabled="!$user().IdMedico"
                        title="Formulario FUA"
                    >
                        <v-icon>mdi-table-headers-eye</v-icon>
                    </v-btn>

                    <v-btn icon color="#00609A"
                        @click="clickCrud('create', item.IdAtencion, true)"
                        :disabled="!$user().IdMedico"
                        title="Generar FUA"
                    >
                        <v-icon>mdi-play</v-icon>
                    </v-btn>
                    
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
    },

    data() {
        return {
            title: 'PENDIENTES',
            headers: [
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Archivo', value: 'NroArchivo' },
                { text: 'Historia', value: 'NroHistoria' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Atiende', value: 'Medico' },
                { text: 'FUA', value: 'IdFua' },
                { text: '', value: 'actions', align: 'center', width: '120px'},
            ],
        }
    },

    methods: {
        clickCrud(action, id, AutoGenerate=false) {
            if(action=='create'){
                const item = {
                    IdAtenciones: [id],
                }
                
                const payload = {
                    IdResponsableFinal: this.$user().IdEmpleado,
                    AutoGenerate,
                }
                this.$emit('click:crud', {
                    action,
                    item,
                    payload,
                })
            }else {

            }
        },
    }
}
</script>

<style>

</style>