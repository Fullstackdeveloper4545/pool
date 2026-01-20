import * as THREE from 'three';

let scene, camera, renderer;
let poolMesh;

export function initDesigner() {
    scene = new THREE.Scene();
    scene.background = new THREE.Color('#f5f5f5');

    camera = new THREE.PerspectiveCamera(
        60,
        window.innerWidth / window.innerHeight,
        0.1,
        1000
    );
    camera.position.set(10, 8, 12);
    camera.lookAt(0, 0, 0);

    renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(
        document.getElementById('designer-canvas').clientWidth,
        document.getElementById('designer-canvas').clientHeight
    );
    document.getElementById('designer-canvas').appendChild(renderer.domElement);

    // Light
    const light = new THREE.DirectionalLight(0xffffff, 1);
    light.position.set(10, 20, 10);
    scene.add(light);
    scene.add(new THREE.AmbientLight(0xffffff, 0.5));

    createPool({
        length: 15,
        width: 8,
        depth: 2,
        water_color: '#0891b2'
    });

    animate();
}

/* CREATE / UPDATE POOL */
function createPool(data) {
    if (poolMesh) {
        scene.remove(poolMesh);
        poolMesh.geometry.dispose();
        poolMesh.material.dispose();
    }

    const geometry = new THREE.BoxGeometry(
        data.length / 5,
        data.depth / 5,
        data.width / 5
    );

    const material = new THREE.MeshStandardMaterial({
        color: new THREE.Color(data.water_color),
        roughness: 0.2,
        metalness: 0.1
    });

    poolMesh = new THREE.Mesh(geometry, material);
    poolMesh.position.y = -data.depth / 10;

    scene.add(poolMesh);
}

/* GLOBAL UPDATE FUNCTION */
window.updateDesigner = function (form) {
    createPool(form);
};

function animate() {
    requestAnimationFrame(animate);
    renderer.render(scene, camera);
}
