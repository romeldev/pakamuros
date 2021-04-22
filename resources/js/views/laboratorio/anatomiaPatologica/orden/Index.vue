<template>
  <div>
    <v-row style="height: 20vh">
      <v-col cols="4">
        <v-card elevation="0">
          <fieldset>
            <legend>BÚSQUEDA</legend>
            <v-row>
              <v-col class="px-1 pt-1 mt-1">
                <v-text-field
                  dense
                  hide-details
                  v-model="search.nro_his_cli"
                  label="N° H.C."
                ></v-text-field>
              </v-col>
              <v-col class="px-1 pt-1 mt-1">
                <v-text-field
                  dense
                  hide-details
                  v-model="search.nro_movim"
                  label="N° Movim."
                ></v-text-field>
              </v-col>
              <v-col class="px-1 pt-1 mt-1">
                <v-text-field
                  dense
                  hide-details
                  v-model="search.nro_cuenta"
                  label="N° Cuenta"
                ></v-text-field>
              </v-col>
              <v-col class="px-1 pt-1 mt-1">
                <v-text-field
                  dense
                  hide-details
                  v-model="search.paciente"
                  label="Paciente"
                ></v-text-field>
              </v-col>
            </v-row>
            <v-row>
              <v-col class="px-1 pt-1 mt-1">
                <v-text-field
                  dense
                  hide-details
                  type="datetime"
                  placeholder="_ _/_ _/_ _ _ _  _ _:_ _"
                  v-mask="['##/##/#### ##:##','##/##/#### ##:##']"
                  v-model="search.fecha_movim_inicio"
                  label="Fecha Movim. Inicio"
                ></v-text-field>
              </v-col>
              <v-col class="px-1 pt-1 mt-1">
                <v-text-field
                  dense
                  hide-details
                  type="datetime"
                  placeholder="_ _/_ _/_ _ _ _  _ _:_ _"
                  v-mask="['##/##/#### ##:##','##/##/#### ##:##']"
                  v-model="search.fecha_movim_fin"
                  label="Fecha Movim. Fin"
                ></v-text-field>
              </v-col>
            </v-row>
          </fieldset>
        </v-card>
      </v-col>
    </v-row>
    <v-row style="height: 35vh">
      <fieldset class="mx-4" height="35vh">
        <legend>LISTADO DE ORDENES</legend>
      </fieldset>
    </v-row>
    <v-row style="height: 35vh">
      <fieldset class="mx-4" height="35vh">
        <legend>DETALLE DE LA ORDEN</legend>
      </fieldset>
    </v-row>
  </div>
</template>

<script>
export default {
  data: () => ({
    search: {
      nro_his_cli: "",
      nro_movim: "",
      nro_cuenta: "",
      paciente: "",
      fecha_movim_inicio: new Date()
        .toLocaleString("en-GB", { timeZone: "America/Lima" })
        .replace(",", "")
        .substr(0, 16),
      fecha_movim_fin: new Date()
        .toLocaleString("en-GB", { timeZone: "America/Lima" })
        .replace(",", "")
        .substr(0, 16),
    },
  }),
  created() {},
};
</script>

<style scoped>
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 2px !important;
  border-style: groove !important;
  border-color: threedface !important;
  border-image: initial !important;
  width: 100%;
}
legend {
  font-size: 14px;
  display: block !important;
  padding-inline-start: 2px !important;
  padding-inline-end: 2px !important;
  border-width: initial !important;
  border-style: none !important;
  border-color: initial !important;
  border-image: initial !important;
}
</style>
