<template>
    <v-card outlined class="ma-2" elevation="0">
        <v-card-subtitle class="pa-0">
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" clearable
                :crud="$can('OrdenesPatologia', 'A')" @click:create="$emit('click:crud')">
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text class="pa-0">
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
            { text: "Tarea", sortable: false, value: "Class", width: "10rem" },
            { text: "Dia Ejecución", sortable: false, value: "DiaEjecucionTexto", width: "10rem" },
            { text: "Hora Ejecución", sortable: false, value: "TiempoEjecucion", width: "10rem" },
            { text: "Ultima Ejecución", sortable: false, value: "UltimaEjecucion", width: "10rem" },
            { text: "Mensaje", sortable: false, value: "Output", },
            { text: "", sortable: false, value: "actions", width: "2rem", },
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
