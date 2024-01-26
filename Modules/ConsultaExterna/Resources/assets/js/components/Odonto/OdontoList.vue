<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :textTag="title" @click:search="getData()" @click:clean="clearForm()" clearable
                :crud="$can('OrdenesPatologia', 'A')" @click:create="$emit('click:crud')">
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch saveQuery loadQuery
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
        title: "ATENCIONES ODONTOLOGICAS",
        icon: "mdi-tooth-outline",
        apiUrl: "/ce/atencion/odonto",
        form: new Form({
            hc: null,
            fechaInicio: Moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: Moment().format('YYYY-MM-DD'),
        }),
        headers: [
            { text: "N° Cuenta", value: "cuenta_atencion_id", width: "5rem" },
            { text: "Paciente", value: "paciente_text" },
            { text: "Edad", value: "edad_text", width: "5rem"  },
            { text: "Especialista", value: "especialista_text" },
            { text: "Ult.Tratamiento", value: "fecha_ultimo_tratamiento" },
            { text: "Reg.", value: "fecha_ultimo_tratamiento" },
            { text: "", value: "actions", width: "5" },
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
