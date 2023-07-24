<template>
    <v-icon :x-small="xSmall" :small="small" :large="large" :x-large="xLarge" v-if="isIcon">
        <slot></slot>
    </v-icon>

    <img v-else :src="imageUrl" alt="Icon Image" :width="sizeImg">
</template>

<script>
export default {
    props: {
        xSmall: {
            type: Boolean,
            default: false
        },
        small: {
            type: Boolean,
            default: false
        },
        large: {
            type: Boolean,
            default: false
        },
        xLarge: {
            type: Boolean,
            default: false
        },
    },
    computed: {

        iconName() {
            return this.$slots.default[0].text
        },

        isIcon() {
            // Verificar si el contenido del slot es un icono
            return /^mdi-/.test(this.iconName);
        },

        imageUrl() {
            const pos = this.iconName.indexOf("-")
            const imgName = this.iconName.substring(pos + 1)
            const url = `/img/icon/${imgName}.png`
            return url
        },

        sizeImg() {
            if( this.xSmall===true) return 12
            else if( this.small===true) return 16
            else if( this.large===true) return 36
            else if( this.xLarge===true) return 40
            else return 24
        }
    }
}
</script>

<style>

</style>
