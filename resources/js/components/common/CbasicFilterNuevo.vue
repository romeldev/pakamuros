<template>
  
    <fieldset class="border-none">
      <legend class="full-width">
      
        <v-row dense no-gutters justify="space-between">
         
          <v-col cols="auto">
          
              <v-chip small label outlined>
                <VueIcon :icon="iconTag" :color="iconColor" />
                {{ textTag }}
              </v-chip>
                <!-- <label class="control-label font-custom"> -->
                  <!-- <strong>Filtros de búsqueda</strong> -->
                  <template >
                  <v-btn class="font-weight-bold font-custom control-label" :color="see_more ? 'primary' : 'error'" small text
                    @click="clickSeeMore">
                    <strong> {{ see_more ? "+ Ver filtros" : "- Ocultar" }}
                    </strong>
                  </v-btn>
                </template>
                <!-- </label> -->
           
              </v-col>
          
            <!-- Botones de Exportar PDF y Excel alineados a la derecha -->
            <!-- <div class="col-md-4 py-1 text-right"> -->
              <!-- <template v-if="pdf || excel ? donwload : false"> -->
                <template>
                <slot name="downloads">
                  <template>
                    <v-btn color="error" v-if="pdf" @click.prevent="clickDownload('pdf')" :loading="loading_submit">
                      <v-icon left> mdi-file-document </v-icon>Exportar PDF
                    </v-btn>
                    <v-btn color="#107D42" dark small v-if="excel" @click.prevent="clickDownload('excel')"
                      :loading="loading_submit">
                      <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
                    </v-btn>
                  </template>
                </slot>
              </template>
            <!-- </div> -->
       
          </v-row>
        </legend>
    
            <div class="row " v-if="!see_more">
              <slot name="filters" :meta="meta"></slot>
              <template v-if="dateFilters">
                <slot name="datefilters">
  
                  <div class="col-md-3 col-lg-2">
                    <v-select v-model="form.period" :items="periods" @change="changePeriod" label="Periodo" hide-details
                      dense outlined ></v-select>
                  </div>
                  <template v-if="form.period === 'month' || form.period === 'between_months'">
                    <v-col cols="12" md="4" lg="2">
                      <v-text-field v-model="form.month_start" type="month" @change="changeDisabledMonths"
                        @keydown.enter="$emit('clicked')" value-format="yyyy-MM" format="MM/yyyy" label="Mes de"
                        hide-details dense outlined></v-text-field>
                    </v-col>
                  </template>
                  <template v-if="form.period === 'between_months'">
                    <v-col cols="12" md="4" lg="2">
                      <v-text-field v-model="form.month_end" type="month" value-format="yyyy-MM" format="MM/yyyy"
                        label="Mes al" hide-details dense outlined></v-text-field>
                    </v-col>
                  </template>
                  <template v-if="form.period === 'date' || form.period === 'between_dates'">
                    <v-col cols="12" md="4" lg="2">
                      <v-text-field v-model="form.date_start" type="date" @change="changeDisabledDates"
                        @keydown.enter="$emit('clicked')" value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Inicio"
                        hide-details dense outlined></v-text-field>
                    </v-col>
                  </template>
                  <template v-if="form.period === 'between_dates'">
                    <v-col cols="12" md="4" lg="2">
                      <v-text-field v-model="form.date_end" type="date" :picker-options="pickerOptionsDates"
                        value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Fin" hide-details dense
                        outlined></v-text-field>
                    </v-col>
                  </template>
                </slot>
              </template>
       
        
              <v-col cols="12" md="4" lg="2">
                <v-btn 
                  color="primary" 
                  @click.prevent="$emit('clicked')" 
                  fab 
                  x-small 
                  title="BUSCAR"
                  :loading="loading_submit">
                  <v-icon>mdi-magnify</v-icon>
                </v-btn>
              </v-col>
              
            </div>
     
  
    </fieldset>
  
  </template>
  
  
  <script>
  export default {
    props: {
      form: { type: Object, required: true },
      dateFilters: { type: Boolean, default: true },
      donwload: { type: Boolean, default: false },
      excel: { type: Boolean, default: true },
      pdf: { type: Boolean, default: true },
      filter: { type: Boolean, default: false, },
      iconColor: { type: String, default: null },
      iconTag: { type: String, required: true, },
      textTag: { type: String, required: true, },
      value: { type: Boolean, default: null },
      loading: { type: Boolean, default: false },
      create: { type: Boolean, default: false },
      resource: { type: String, required: true },
     
    },
    data: () => ({
      see_more: false,
      loading_submit: false,
      meta: new Array(),
      records: new Array(),
      periods: [
        { value: "month", text: "Por mes" },
        { value: "between_months", text: "Entre meses" },
        { value: "date", text: "Por fecha" },
        { value: "between_dates", text: "Entre fechas" },
      ],
      pickerOptionsDates: {
        disabledDate: (time) => {
          time = Moment(time).format("YYYY-MM-DD");
          return this.form.date_start > time;
        },
      },
    }),
    async mounted() {
      await this.fetchResources();
    },
    computed: {
      see_more: {
        get() {
          return this.isNotNull(this.value) ? this.value : this.seeMore;
        },
        set(value) {
          this.seeMore = value;
          this.$emit('input', value);
        }
      }
    },
    methods: {
  
  
      clickSeeMore() {
        this.seeMoreCmp = !this.seeMoreCmp;
      },
      clickClean() {
        this.$router.replace({
          name: this.$route.name,
          query: {},
        })
        this.$emit('click:clean');
      },
      clickSeeMore() {
        this.see_more = !this.see_more;
      },
      clickDownload(type) {
        let query = QueryString.stringify({
          ...this.form,
        });
        window.open(`/${this.resource}/${type}/?${query}`, "_blank");
      },
      changeDisabledDates() {
        if (this.form.date_end < this.form.date_start) {
          this.form.date_end = this.form.date_start;
        }
      },
      changeDisabledMonths() {
        if (this.form.month_end < this.form.month_start) {
          this.form.month_end = this.form.month_start;
        }
      },
      changePeriod() {
        if (this.form.period === "month") {
          this.form.month_start = Moment().format("YYYY-MM");
          this.form.month_end = Moment().format("YYYY-MM");
        }
        if (this.form.period === "between_months") {
          this.form.month_start = Moment().startOf("year").format("YYYY-MM");
          this.form.month_end = Moment().endOf("year").format("YYYY-MM");
        }
        if (this.form.period === "date") {
          this.form.date_start = Moment().format("YYYY-MM-DD");
          this.form.date_end = Moment().format("YYYY-MM-DD");
        }
        if (this.form.period === "between_dates") {
          this.form.date_start = Moment().startOf("month").format("YYYY-MM-DD");
          this.form.date_end = Moment().endOf("month").format("YYYY-MM-DD");
        }
      },
      async fetchResources() {
        try {
          let { data } = await axios.get(`/${this.resource}/filter`);
          this.meta = data;
        } catch (error) {
          this.$store.dispatch("SHOW_ERROR", error);
        }
      },
    },
  };
  </script>
  
  <style scoped>
  /* Puedes agregar estilos personalizados aquí si es necesario */
  </style>