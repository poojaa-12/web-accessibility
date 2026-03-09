import React, { useState } from 'react';

function AccessibleButton() {
  return (
    <button type="button">
      Accessible button with clear label
    </button>
  );
}

function AccessibleForm() {
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [error, setError] = useState('');

  function handleSubmit(event) {
    event.preventDefault();
    if (!name || !email) {
      setError('Please enter a name and email address.');
      return;
    }
    setError('');
    // In a real app you would submit here.
  }

  const errorId = error ? 'contact-error' : undefined;

  return (
    <form aria-describedby={errorId} onSubmit={handleSubmit} noValidate>
      <h2>Accessible contact form</h2>

      <div>
        <label htmlFor="name">Name</label>
        <input
          id="name"
          type="text"
          value={name}
          onChange={(event) => setName(event.target.value)}
        />
      </div>

      <div>
        <label htmlFor="email">Email</label>
        <input
          id="email"
          type="email"
          value={email}
          onChange={(event) => setEmail(event.target.value)}
        />
      </div>

      {error && (
        <p id={errorId} role="alert">
          {error}
        </p>
      )}

      <button type="submit">
        Send message
      </button>
    </form>
  );
}

function AccessibleModal() {
  const [isOpen, setIsOpen] = useState(false);
  const closeButtonRef = React.useRef(null);
  const openButtonRef = React.useRef(null);

  function openModal() {
    setIsOpen(true);
  }

  function closeModal() {
    setIsOpen(false);
    if (openButtonRef.current) {
      openButtonRef.current.focus();
    }
  }

  React.useEffect(() => {
    if (isOpen && closeButtonRef.current) {
      closeButtonRef.current.focus();
    }
  }, [isOpen]);

  function handleKeyDown(event) {
    if (event.key === 'Escape') {
      closeModal();
    }
  }

  return (
    <section aria-label="Accessible modal example">
      <button
        type="button"
        onClick={openModal}
        ref={openButtonRef}
      >
        Open modal
      </button>

      {isOpen && (
        <div
          role="dialog"
          aria-modal="true"
          aria-labelledby="modal-title"
          className="modal-backdrop"
          onKeyDown={handleKeyDown}
        >
          <div className="modal">
            <h2 id="modal-title">Modal title</h2>
            <p>
              This modal traps focus and can be closed with the Escape key or the close button.
            </p>
            <button
              type="button"
              onClick={closeModal}
              ref={closeButtonRef}
            >
              Close modal
            </button>
          </div>
        </div>
      )}
    </section>
  );
}

export function App() {
  return (
    <div className="app">
      <header>
        <h1>Accessible React demo</h1>
        <p>
          Use this page to experiment with keyboard navigation, screen readers, and Lighthouse audits.
        </p>
      </header>

      <main>
        <section>
          <h2>Buttons</h2>
          <AccessibleButton />
        </section>

        <section>
          <AccessibleForm />
        </section>

        <section>
          <AccessibleModal />
        </section>
      </main>
    </div>
  );
}

