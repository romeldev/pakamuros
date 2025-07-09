<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter v-model="form.seeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')">
                <template #body.append>
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field label="Nombre | Código" v-model="form.Search" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6" md="3">
                        <v-select label="Área" v-model="form.IdArea" :items="meta.areas" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="auto">
                        <!-- <div class="ml-2 mt-2"> -->
                            <VueSwitch v-model="form.EsPlantilla" labelTrue="Es Plantilla" @change="getData()" />
                        <!-- </div> -->
                    </v-col>
                </template>
                <template #crud>
                    <v-col cols="auto">
                        <v-btn color="primary" small @click="$emit('click:crud', 'create', false)">
                            <v-icon size="20">mdi-plus</v-icon>&nbsp;
                            Nuevo Examen
                        </v-btn>
                        <v-btn color="warning" small @click="$emit('click:crud', 'create', true)">
                            <v-icon size="20">mdi-plus</v-icon>&nbsp;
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
                    <v-chip :color="item.Activo ? 'success' : 'error'" x-small>
                        {{ item.Activo ? 'ACTIVO' : 'INACTIVO' }}
                    </v-chip>
                </template>
                <template #EsPlantilla="{ item }">
                    <v-chip :color="item.EsPlantilla ? 'success' : 'error'" x-small>
                        {{ item.EsPlantilla ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #Confidencial="{ item }">
                    <v-chip :color="item.Confidencial ? 'success' : 'error'" x-small>
                        {{ item.Confidencial ? 'Si' : 'No' }}
                    </v-chip>
                </template>
                <template #Automatico="{ item }">
                    <v-chip :color="item.Automatico ? 'success' : 'error'" x-small>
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
        title: "EXÁMENES DE LABORATORIO",
        icon: "mdi-clipboard-check-outline",
        apiUrl: "/lab/plantilla/examen",
        meta: [],
        form: new Form({
            seeMore: true,
            Search: null,
            IdArea: null,
            EsPlantilla: null,
        }),
        headers: [
            // { text: "Id", value: "IdExamenPlantilla" },
            { text: "Nombre", value: "Descripcion", width: '500' },
            { text: "Código CPT", value: "Codigo", align: 'center' },
            { text: "Estado", value: "Activo", align: 'center' },
            { text: "Confidencial", value: "Confidencial", align: 'center' },
            { text: "Área", value: "Area", align: 'center' },
            { text: "Prioridad", value: "Prioridad", align: 'center' },
            { text: "Automático", value: "Automatico", align: 'center' },
            // { text: "CustomView", value: "CustomView", align: 'center' },
            { text: "Es Plantilla", value: "EsPlantilla", align: 'center' },
            { text: "N° Pruebas", value: "NroPruebas", align: 'center' },
            { text: "Acciones", value: "actions", align: 'center' },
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
