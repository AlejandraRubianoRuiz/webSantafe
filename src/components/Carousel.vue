<template>
  <div id="carousel">
    <b-carousel img-width="auto" v-model="slide" :interval="4000" controls indicators background="#ababab"
      style="text-shadow: 1px 1px 2px #333" @sliding-start="onSlideStart" @sliding-end="onSlideEnd">
      <!-- Slides with image only -->
      <b-carousel-slide caption="Servicio de Corte con Plasma en Mesa CNC" text="Manejamos altos estándares de calidad."
        :img-src="require('@/assets/Slider04.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide caption="Servicio de Corte con Plasma en Mesa CNC" text="Manejamos altos estándares de calidad."
        :img-src="require('@/assets/estructura_mt.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide caption="Fabricación de perfiles y estructuras acorde a sus necesidades."
        text="Cumplimos con sus requisitos." :img-src="require('@/assets/perfiles.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide caption="Servicio de Corte con Plasma en Mesa CNC" text="Manejamos altos estándares de calidad."
        :img-src="require('@/assets/mesacnc.jpg')">
      </b-carousel-slide>
    </b-carousel>
  </div>
</template>
<script>
export default {
  data() {
    return {};
  },
};
</script>
<style>
#carousel {
  border-radius: 5px;
  height: auto;
  width: 70%;
  margin-bottom: 10px;
  margin-left: auto;
  margin-right: auto;
}
</style>