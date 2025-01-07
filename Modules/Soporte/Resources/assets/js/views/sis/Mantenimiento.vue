<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12" sm="12" md="12">
                <v-alert prominent text type="info">
                    El mantenimiento de asegurados es una acción que tiene como objetivo actualizar la información de los seguros
                    asociados a los diferentes pacientes. Dada la cantidad de pacientes asegurados, esta acción tomará un tiempo importante.
                    A continuación puede comenzar el mantenimiento. Si se cierra el sitio web, puede hacer clic en el botón continuar el mantenimiento previo para reanudar.
                </v-alert>
            </v-col>
            <v-col cols="12" sm="12" md="6">
                <v-btn :loading="loadingButton" block @click="manteniance()">
                    Ejecutar acción de mantenimiento
                </v-btn>
            </v-col>
            <v-col cols="12" sm="12" md="6">
                <v-btn :loading="loadingButton" block @click="individualManteniance()" color="warning">
                    Continuar mantenimiento previo
                </v-btn>
            </v-col>
        </v-row>

        <v-row>
            <v-col cols="12 mt-2">
                <h5>RESULTADOS</h5>
                <!-- <hr> -->
                <v-simple-table dense>
                    <template v-slot:default>
                        <thead>
                            <tr>
                                <th class="text-center">ID SIASIS</th>
                                <th class="text-center">PENDIENTE</th>
                                <th class="text-center">TOTAL</th>
                                <th class="text-center">MENSAJE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">{{ idSiasisCurrent}}</td>
                                <td class="text-center">{{ pendingCount }}</td>
                                <td class="text-center">{{ totalCount }}</td>
                                <td class="text-center">{{ result }}</td>
                            </tr>
                        </tbody>
                    </template>
                </v-simple-table>
            </v-col>
        </v-row>

    </v-container>
</template>

<script>
export default {
    data: () => ({
        loadingButton: false,
        idSiasisCurrent: null,
        executed: false,
        pendingCount: null,
        totalCount: null,
        result: "Sin resultados"
    }),
    created() {
        console.log(this.userEx);
    },
    methods: {
        manteniance()
        {
            this.loadingButton = true;
            axios
                .post("/api/sis/filiacion/programar_mantenimiento")
                .then(({data}) => {
                    if (data.status == "200") {
                        if (data.message === "OK")
                        {
                            this.idSiasisCurrent = data.idSiasis;
                            this.executed = false;
                            this.individualManteniance();
                        }
                    }

                })
                .finally(() => {
                    this.loadingButton = false;
                });

        },

        individualManteniance() {
            if(this.executed === false)
            {
                this.loadingButton = true;
                axios
                    .post("/api/sis/filiacion/mantenimiento_individual", {
                        idSiasis: this.idSiasisCurrent,
                    })
                    .then(({data}) => {
                        if (data.status == "200") {
                            if (data.message === "OK")
                            {
                                let datos               = data.data;
                                this.idSiasisCurrent    = datos.idSiasisNext;
                                this.result             = datos.result;
                                this.pendingCount       = datos.pendingCount;
                                this.totalCount         = datos.totalCount;
                                this.executed           = true;

                                if(datos.idSiasisNext != null)
                                {
                                    this.executed = false;
                                    this.individualManteniance();
                                }
                            }
                        }

                    })
                    .finally(() => {
                        this.loadingButton = false;
                    });
            }
        },

    },
};
</script>
