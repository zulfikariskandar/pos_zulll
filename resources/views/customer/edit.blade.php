<h3>Add Customer</h3>
<form action="{{ route('customer.update', $dataeditcustomer->customer_id) }}" method="POST">
    {{ csrf_field() }}
    @method('PUT')
    <label>Customers Name :</label>
    <input type="text" name="name" value="{{$dataeditcustomer->name}}">
    <br>
    <label>Phone :</label>
   <textarea name="phone">{{$dataeditcustomer->phone}}</textarea>
    <br>
    <label>Address</label>
    <textarea name="address">{{$dataeditcustomer->address}}</textarea>
    <br>
    <button type="submit">Update</button>
</form>
