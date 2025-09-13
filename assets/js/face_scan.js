const video = document.getElementById('webcam');
const canvas = document.getElementById('canvas');
const capture = document.getElementById('capture');
const face_input = document.getElementById('face_image');

navigator.mediaDevices.getUserMedia({ video: true })
  .then(stream => video.srcObject = stream);

capture.addEventListener('click', () => {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    face_input.value = canvas.toDataURL('image/png');
    alert("Face captured successfully!");
});
