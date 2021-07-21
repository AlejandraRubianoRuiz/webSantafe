<template>
  <div id="carousel">
    <b-carousel
    img-width="900"
      v-model="slide"
      :interval="4000"
      controls
      indicators
      background="#ababab"
      style="text-shadow: 1px 1px 2px #333"
      @sliding-start="onSlideStart"
      @sliding-end="onSlideEnd"
    >
      <!-- Slides with image only -->
      <b-carousel-slide :img-src="require('@/assets/Slider01.jpg')" fluid> 
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider02.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider03.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider04.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider05.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider06.jpg')" fluid>
      </b-carousel-slide>
      <b-carousel-slide
        caption="Servicio de Punzonado"
        text="Satisfacemos sus necesidades"
        :img-src="require('@/assets/Slider07.jpg')"
      >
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
  border: solid #7F807A 3px; 
  border-radius: 5px;
  height: auto;
  width: 80%;
  margin-bottom: 10px;
  margin-left: auto;
  margin-right: auto;
  }

</style>