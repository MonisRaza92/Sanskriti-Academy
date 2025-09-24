<div class="container <?php echo empty($events) ? 'd-none' : ''; ?>">
    <div class="row">
    <div class="col-lg-8 col-12 mb-3 px-4 ps-lg-3">
    <?php
    $sliderImages = [];
    if (!empty($events)) {
        foreach ($events as $event) {
            if (!empty($event['event_image'])) {
                $sliderImages[] = [
                    'image' => $event['event_image'],
                    'link' => !empty($event['event_link']) ? $event['event_link'] : null
                ];
            }
        }
    }
    ?>
    <?php if (!empty($sliderImages)) : ?>
        <style>
            #event-slider {
                width: 100%;
                height: 400px;
                overflow: hidden;
                position: relative;
            }
            #event-slider img {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: opacity 0.5s ease-in-out;
            }
            @media screen and (max-width: 768px) {
                #event-slider {
                    height: 250px;
                }
            }
            .slider-button {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background-color: rgba(0, 0, 0, 0.5);
                color: #fff;
                border: none;
                padding: 10px;
                cursor: pointer;
                z-index: 10;
                border-radius: 50%;
            }
            .slider-button.prev {
                left: 10px;
            }
            .slider-button.next {
                right: 10px;
            }
        </style>

        <div id="event-slider" class="rounded">
            <?php foreach ($sliderImages as $idx => $imgData) : ?>
                <?php if ($imgData['link']) : ?>
                    <a href="<?php echo htmlspecialchars($imgData['link']); ?>" target="_blank"
                        style="position:absolute;top:0;left:0;width:100%;height:100%;">
                        <img src="<?php echo htmlspecialchars($imgData['image']); ?>"
                            class="img-fluid rounded"
                            style="opacity:<?php echo $idx === 0 ? '1' : '0'; ?>;"
                            data-slider-index="<?php echo $idx; ?>">
                    </a>
                <?php else : ?>
                    <img src="<?php echo htmlspecialchars($imgData['image']); ?>"
                        class="img-fluid rounded"
                        style="opacity:<?php echo $idx === 0 ? '1' : '0'; ?>;"
                        data-slider-index="<?php echo $idx; ?>">
                <?php endif; ?>
            <?php endforeach; ?>

            <!-- Swipe Buttons -->
            <button class="slider-button prev">&#10094;</button>
            <button class="slider-button next">&#10095;</button>
        </div>

        <script>
            (function () {
                const images = document.querySelectorAll('#event-slider img');
                const prevBtn = document.querySelector('.slider-button.prev');
                const nextBtn = document.querySelector('.slider-button.next');
                let current = 0;
                let interval;

                function showImage(index) {
                    images.forEach((img, i) => {
                        img.style.opacity = (i === index) ? '1' : '0';
                    });
                }

                function nextImage() {
                    current = (current + 1) % images.length;
                    showImage(current);
                }

                function prevImage() {
                    current = (current - 1 + images.length) % images.length;
                    showImage(current);
                }

                // Auto slide
                function startAutoSlide() {
                    interval = setInterval(nextImage, 3000);
                }

                // Pause and restart on button click
                function pauseAndSlide(action) {
                    clearInterval(interval);
                    action();
                    startAutoSlide();
                }

                nextBtn.addEventListener('click', () => pauseAndSlide(nextImage));
                prevBtn.addEventListener('click', () => pauseAndSlide(prevImage));

                startAutoSlide(); // start on load
            })();
        </script>
    <?php else : ?>
        <li class="list-group-item">No events found.</li>
    <?php endif; ?>
</div>

        <div class="col-lg-4 col-12 mb-5 px-4 px-lg-0 pe-lg-3">
            <div class="card" style="border: 2px solid #920000; height: 400px; overflow: hidden; scrollbar-width: none;">
                <div class="card-header" style="background-color:var(--accent-color);">
                    <h5 class="mb-0 text-white text-uppercase ">Upcoming Events</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php if (!empty($events)) : ?>
                            <?php foreach ($events as $event) : ?>
                                <?php if (empty($event['event_image'])) : ?>
                                    <li class="list-group-item ps-0 py-1" style="display: flex; justify-content: space-between; align-items: center;">
                                        <a class="btn text-uppercase fw-bold" href="<?php echo htmlspecialchars($event['event_link']); ?>" target="_blank">
                                            <?php echo htmlspecialchars($event['event_name']); ?>
                                        </a>
                                        <i class="fas fa-external-link-alt"></i>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <li class="list-group-item">No upcoming events found.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>