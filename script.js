const images = document.querySelectorAll('.slider-img');
const controlls = document.querySelectorAll('.controlls');
let imgIndex = 0;

function showSlider(index) {
    images[imgIndex].classList.remove('active');
    images[index].classList.add('active');
    imgIndex = index;
}

controlls.forEach((e) => {
    e.addEventListener('click', (event) => {
        if (event.target.classList.contains('prev')){
            let index = imgIndex - 1;

            if(index < 0){
                index = images.length - 1;
            }

            showSlider(index);
        } else if (event.target.classList.contains('next')){
            let index = imgIndex + 1;

            if(index >= images.length){
                index = 0;
            }

            showSlider(index);
        }
    })
})

showSlider(imgIndex);