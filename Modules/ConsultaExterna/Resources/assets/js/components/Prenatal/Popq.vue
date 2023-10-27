<template>
  <v-card>
    <v-card-title>
      {{ title }}
    </v-card-title>
    <v-card-text>
      <v-row no-gutters>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="Aa"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="Ba"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="Ca"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="gh"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="pb"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="tvl"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="Ap"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="Bp"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>
        <v-col cols="12" sm="4">
          <v-text-field
            outlined
            label="D"
            class="no-radius"
            hide-details="auto"
          ></v-text-field>
        </v-col>

        <v-col cols="12" class="mt-3">
          <v-chip
            @click="showLeyend = !showLeyend"
            color="cyan"
            label
            text-color="white"
            small
          >
            <v-icon left>
              {{ showLeyend ? "mdi-menu-up" : "mdi-menu-down" }}
            </v-icon>
            Leyenda
          </v-chip>

          <v-row no-gutters v-show="showLeyend">
            <v-col cols="12" sm="4" class="text-caption">
              <b>Aa:</b> Pared anterior
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>Ba:</b> Pared anterior
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>C:</b> Cuello uterino o cúpula
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>gh:</b> Hiato genital
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>pb:</b> Cuerpo perinatal
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>tvl:</b> Largo vagital total
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>Ap:</b> Pared posterior
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>Bp:</b> Pared posterior
            </v-col>
            <v-col cols="12" sm="4" class="text-caption">
              <b>D:</b> Fórmix posterior
            </v-col>
          </v-row>
        </v-col>
      </v-row>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  data() {
    return {
      title: "POPQ",

      showLeyend: false,
    };
  },
};
</script>

<style scoped>
.no-radius >>> fieldset {
  border-radius: 0 !important;
}
</style>