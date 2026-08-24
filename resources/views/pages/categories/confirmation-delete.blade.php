<!-- Modal -->
<div class="modal fade" id="confirmationDelete-{{ $category->id }}" tabindex="-1" 
aria-labelledby="confirmationDeleteLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="/categories/{{ $category->id }}" method="post">
        @csrf
        @method('DELETE')
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fs-5" 
                id="conformationDeleteLabel">Konfirmasi Hapus</h1>
                <button type="button" class="btn btn-default" 
                data-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <span>Apakah anda yakin akan menghapus data ini?</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-outline-danger">Ya, hapus!</button>
            </div>
        </div>
    </form>
  </div>
</div>