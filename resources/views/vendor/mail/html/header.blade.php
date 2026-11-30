@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            @if (trim($slot) === 'Laravel')
                <img src="https://baseballindia.com/images/logo.png" class="logo" alt="ABFI Logo">
            @else
             <img src="https://baseballindia.com/images/logo.png" class="logo" alt="ABFI Logo">
                {!! $slot !!}
            @endif
        </a>
    </td>
</tr>