<template>
  <div id="carousel">
    <b-carousel
      id="carousel-1"
      v-model="slide"
      :interval="4000"
      controls
      indicators
      background="#ababab"
      img-width="650"
      img-height="350"
      style="text-shadow: 1px 1px 2px #333"
      @sliding-start="onSlideStart"
      @sliding-end="onSlideEnd"
    >
      <!-- Slides with image only -->
      <b-carousel-slide :img-src="require('@/assets/Slider01.jpg')">
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider02.jpg')">
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider03.jpg')">
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider04.jpg')">
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider05.jpg')">
      </b-carousel-slide>
      <b-carousel-slide :img-src="require('@/assets/Slider06.jpg')">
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
#carousel-1 {
  margin-bottom: 10px;
  margin-left: 10px;
  margin-right: 10px;
}
</style>