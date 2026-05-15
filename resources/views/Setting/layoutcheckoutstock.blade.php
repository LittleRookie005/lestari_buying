<form id="form1" autocomplete="off">
    <div>
        <label class="form-label">Material Request Stock</label>
        <table class="table table-bordered table-hover table-sm mt-4" id="tableorder">
            <thead class="table-secondary sticky-top zindex-2">
                <tr class="text-center">
                    <th>Product</th>
                    <th>Deskripsi</th>
                    <th>Unit</th>
                    <th>Qty</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                <tr>
                    <td class="text-center" style="width: 10%">{{$item->ID}}</td>
                    <td class="text-center" style="width: 30%">{{$item->Description}}</td>
                    <td class="text-center" style="width: 13%">{{$item->Unit}}</td>
                    <td class="text-center" style="width: 15%">
                        <input type="number" name="qty[]" id="qty" value="" class="form-control" style="text-align: center" autocomplete="off">
                        <input type="hidden" name="id_product[]" id="id_product" value="{{$item->ID}}" class="form-control" style="text-align: center" autocomplete="off">
                    </td>
                    <td class="text-center">
                        <input type="text" name="note[]" id="note" value="" class="form-control" style="text-align: center" autocomplete="off">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</form>
<script>

</script>