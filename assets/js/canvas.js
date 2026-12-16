(function (window) {
  class DrawingCanvas {
    constructor(canvas, enabled) {
      this.canvas = canvas;
      this.ctx = canvas.getContext('2d');
      this.enabled = enabled;
      this.drawing = false;
      this.points = [];
      this.color = '#18181b';
      this.width = 5;
      this.eraserEnabled = false;
      this.bind();
    }

    setEnabled(enabled) { this.enabled = enabled; }
    setStyle(color, width) { this.color = color; this.width = width; }
    setEraserEnabled(enabled) { this.eraserEnabled = enabled; }

    currentStroke(points) {
      return {
        color: this.color,
        width: this.width,
        erase: this.eraserEnabled,
        points
      };
    }

    point(event) {
      const rect = this.canvas.getBoundingClientRect();
      return {
        x: Math.max(0, Math.min(1, (event.clientX - rect.left) / rect.width)),
        y: Math.max(0, Math.min(1, (event.clientY - rect.top) / rect.height))
      };
    }

    bind() {
      this.canvas.addEventListener('pointerdown', (event) => {
        if (!this.enabled) return;
        this.drawing = true;
        this.canvas.setPointerCapture(event.pointerId);
        this.points = [this.point(event)];
      });
      this.canvas.addEventListener('pointermove', (event) => {
        if (!this.drawing || !this.enabled) return;
        const next = this.point(event);
        const previous = this.points[this.points.length - 1];
        this.points.push(next);
        this.drawStroke(this.currentStroke([previous, next]));
      });
      this.canvas.addEventListener('pointerup', () => {
        if (!this.drawing) return;
        this.drawing = false;
        if (this.points.length) {
          window.dispatchEvent(new CustomEvent('pintur:stroke', {
            detail: this.currentStroke(this.points)
          }));
        }
      });
    }

    clear() { this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height); }
    redraw(strokes) { this.clear(); (strokes || []).forEach((stroke) => this.drawStroke(stroke)); }

    drawStroke(stroke) {
      const points = stroke.points || [];
      if (!points.length) return;
      const ctx = this.ctx;
      ctx.save();
      ctx.globalCompositeOperation = stroke.erase ? 'destination-out' : 'source-over';
      ctx.strokeStyle = stroke.color || '#18181b';
      ctx.lineWidth = Number(stroke.width || 5) * (this.canvas.width / 900);
      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      ctx.beginPath();
      ctx.moveTo(points[0].x * this.canvas.width, points[0].y * this.canvas.height);
      if (points.length === 1) {
        ctx.lineTo(points[0].x * this.canvas.width + 0.01, points[0].y * this.canvas.height);
      } else {
        points.slice(1).forEach((point) => ctx.lineTo(point.x * this.canvas.width, point.y * this.canvas.height));
      }
      ctx.stroke();
      ctx.restore();
    }
  }
  window.PinturCanvas = DrawingCanvas;
})(window);