//
import { useEffect, useRef } from "react";

export default function BeeAnimation() {
  const canvasRef = useRef(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    const ctx = canvas.getContext("2d");

    function resize() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }

    resize();
    window.addEventListener("resize", resize);

    const bees = [];

    for (let i = 0; i < 3; i++) {
      bees.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height * 0.5,
        size: 28,
        angle: Math.random() * Math.PI * 2,
        speed: 1.4 + Math.random() * 1,
      });
    }

    function drawBee(b) {
      const { x, y, size } = b;

      // Wings
      ctx.fillStyle = "rgba(255, 255, 255, 0.9)";
      ctx.beginPath();
      ctx.ellipse(x - size / 2, y - size / 2, size / 2, size / 3, 0, 0, Math.PI * 2);
      ctx.fill();

      ctx.beginPath();
      ctx.ellipse(x + size / 2, y - size / 2, size / 2, size / 3, 0, 0, Math.PI * 2);
      ctx.fill();

      // Body
      ctx.fillStyle = "#fbbf24";
      ctx.beginPath();
      ctx.ellipse(x, y, size, size * 0.7, 0, 0, Math.PI * 2);
      ctx.fill();

      // Stripes
      ctx.fillStyle = "black";
      ctx.fillRect(x - size * 0.6, y - 5, size * 0.3, 10);
      ctx.fillRect(x, y - 5, size * 0.3, 10);

      // Outline
      ctx.strokeStyle = "black";
      ctx.lineWidth = 3;
      ctx.beginPath();
      ctx.ellipse(x, y, size, size * 0.7, 0, 0, Math.PI * 2);
      ctx.stroke();
    }

    function animate() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);

      bees.forEach((b) => {
        b.angle += (Math.random() - 0.5) * 0.25;
        b.x += Math.cos(b.angle) * b.speed;
        b.y += Math.sin(b.angle) * b.speed;

        if (b.x < 0) b.x = canvas.width;
        if (b.x > canvas.width) b.x = 0;
        if (b.y < 0) b.y = canvas.height;
        if (b.y > canvas.height) b.y = 0;

        drawBee(b);
      });

      requestAnimationFrame(animate);
    }

    animate();

    return () => window.removeEventListener("resize", resize);
  }, []);

  return (
    <canvas
      ref={canvasRef}
      className="pointer-events-none fixed inset-0 -z-10"
      style={{ zIndex: 2 }}
    />
  );
}
