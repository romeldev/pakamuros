<template>
    <v-icon v-if="$isIcon(icon)" :color="color">{{ icon }} </v-icon>
    <img v-else-if="$isImgIcon(icon)" :src="$imgIcon(icon)" width="24" height="24" />
    <img v-else :src="$gifIcon(icon)" width="24" height="24" />
</template>

<script>
export default {
    name: 'VueIcon',
    props: {
        icon: { type: String, required: true },
        color: { type: String, default: null },
    }

}
</script>

<style></style>
