<template>
    <v-card elevation="0">
        <!-- <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" clearable
                :crud="$can('OrdenesPatologia', 'A')" @click:create="$emit('click:crud')">
            </CDataFilter>
        </v-card-subtitle> -->
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="triggerEvent('create', null)"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template #actions="{ item }">
                    <CDataActionsDial @click="triggerEvent($event, item)">
                    </CDataActionsDial>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    data: () => ({
        title: "TAREAS PROGRAMADAS",
        icon: "mdi-code-not-equal-variant",
        apiUrl: "/general/tareas-programadas",
        form: new Form({
            hc: null,
            fechaInicio: Moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: Moment().format('YYYY-MM-DD'),
        }),
        headers: [
            { text: "Tarea", sortable: false, value: "Class", width: "10rem", align: 'center' },
            { text: "Dia Ejecución", sortable: false, value: "DiaEjecucionTexto", width: "10rem", align: 'center' },
            { text: "Hora Ejecución", sortable: false, value: "TiempoEjecucion", width: "10rem", align: 'center' },
            { text: "Ultima Ejecución", sortable: false, value: "UltimaEjecucion", width: "10rem", align: 'center' },
            { text: "Mensaje", sortable: false, value: "Output", align: 'center' },
            { text: "Acciones", sortable: false, value: "actions", width: "2rem", align: 'center' },
        ]
    }),
    mounted() {
    },
    methods: {
        async getData(reset = true) {
            await this.$nextTick();
            await this.$refs.dataTable.getRecords(reset)
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        async eliminar(item) {
            try {
                if (!confirm("¿Está seguro de eliminar este registro?")) return;
                let form = new Form(item);
                let { data } = await form.req(this.apiUrl, 'delete');
                await this.getData();
            } catch (error) {
                this.$toast('error', error);
            }
        },
        triggerEvent(event, item) {
            if (event == 'delete') {
                this.eliminar(item);
            } else {
                this.$emit('click:crud', event, item);
            }
        },
    },

}
</script>

<style></style>
