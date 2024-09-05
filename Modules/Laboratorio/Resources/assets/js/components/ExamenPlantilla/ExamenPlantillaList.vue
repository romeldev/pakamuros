<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter v-model="form.seeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')">
                <template #body.append>
                    <v-col cols="12" md="4">
                        <v-text-field label="Descripción" v-model="form.Descripcion" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-select label="Área" v-model="form.IdArea" :items="meta.areas" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="3">
                        <div class="ml-2 mt-2">
                            <VueSwitch v-model="form.EsPlantilla" labelTrue="PLANTILLAS" @change="getData()"/>
                        </div>
                    </v-col>
                </template>
                <template #crud>
                    <v-col cols="auto">
                        <v-btn color="primary" small outlined @click="$emit('click:crud', 'create', false)">
                            <v-icon left>mdi-plus</v-icon>
                            Nuevo Examen
                        </v-btn>
                        <v-btn color="warning" small outlined @click="$emit('click:crud', 'create', true)">
                            <v-icon left>mdi-plus</v-icon>
                            Nuevo Plantilla
                        </v-btn>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template #Activo="{ item }">
                    <v-chip :color="item.Activo ? 'success' : 'error'" x-small outlined label>
                        {{ item.Activo ? 'ACTIVO' : 'INACTIVO' }}
                    </v-chip>
                </template>
                <template #EsPlantilla="{ item }">
                    <v-chip :color="item.EsPlantilla ? 'warning' : ''" x-small label>
                        {{ item.EsPlantilla ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #Confidencial="{ item }">
                    <v-chip :color="item.Confidencial ? 'primary' : ''" x-small outlined>
                        {{ item.Confidencial ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #Automatico="{ item }">
                    <v-chip :color="item.Automatico ? 'primary' : ''" x-small outlined>
                        {{ item.Automatico ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, !item.Child, item)" hiddeDelete
                        :permissions="permissions" />
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>

</template>

<script>
export default {
    data: () => ({
        permissions: 'LabPlantillas',
        title: "Examenes de Laboratorio",
        icon: "mdi-clipboard-check-outline",
        apiUrl: "/lab/plantilla/examen",
        meta: [],
        form: new Form({
            seeMore: true,
            Descripcion: null,
            IdArea: null,
            EsPlantilla: null,
        }),
        headers: [
            { text: "Id", value: "IdExamenPlantilla" },
            { text: "Descripcion", value: "Descripcion" },
            { text: "CodigoCPT", value: "Codigo" },
            { text: "Estado", value: "Activo" },
            { text: "Confidencial", value: "Confidencial" },
            { text: "Area", value: "Area" },
            { text: "Prioridad", value: "Prioridad" },
            { text: "Automatico", value: "Automatico" },
            { text: "CustomView", value: "CustomView" },
            { text: "EsPlantilla", value: "EsPlantilla" },
            { text: "N°Pruebas", value: "NroPruebas" },
            { text: "Actions", value: "actions" },
        ]
    }),
    mounted() {
        this.getMeta();
    },
    methods: {
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        clearForm() {
            this.form.reset();
            this.$refs.dataTable.clearFilters();
            this.getData();
        },
        async getMeta() {
            try {
                let params = { service: 'getMetaCRUDExamenPlantilla' };
                let { data } = await axios.get('/laboratorio/common', { params })
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
    },

}
</script>

<style></style>
